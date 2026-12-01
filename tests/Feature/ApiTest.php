<?php

namespace Tests\Feature;

use App\House;
use App\User;
use Database\Factories\HouseFactory;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 登录并返回 token
     */
    protected function loginAndGetToken(User $user): string
    {
        $response = $this->postJson('/api/v1/login', [
            'email'    => $user->email,
            'password' => 'password',
        ]);

        $response->assertOk()->assertJsonPath('success', true);

        return $response->json('token');
    }

    public function test_api_login_issues_token(): void
    {
        $user = UserFactory::new()->create(['email' => 'api@example.com']);

        $response = $this->postJson('/api/v1/login', [
            'email'    => 'api@example.com',
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.email', 'api@example.com')
            ->assertJsonStructure(['token']);

        // 用 token 访问受保护接口
        $this->withToken($response->json('token'))
            ->getJson('/api/v1/user')
            ->assertOk()
            ->assertJsonPath('email', 'api@example.com');
    }

    public function test_api_login_rejects_bad_credentials(): void
    {
        UserFactory::new()->create(['email' => 'api@example.com']);

        $this->postJson('/api/v1/login', [
            'email'    => 'api@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(401)->assertJsonPath('success', false);
    }

    public function test_protected_routes_require_token(): void
    {
        $this->getJson('/api/v1/user')->assertStatus(401);
        $this->getJson('/api/v1/user/favorites')->assertStatus(401);
        $this->postJson('/api/v1/houses')->assertStatus(401);
    }

    public function test_public_houses_index_and_featured(): void
    {
        HouseFactory::new()->count(3)->create();
        HouseFactory::new()->featured()->create();

        $this->getJson('/api/v1/houses')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(4, 'data.data');

        $this->getJson('/api/v1/houses/featured/list')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_authenticated_user_can_create_house(): void
    {
        $user  = UserFactory::new()->create();
        $token = $this->loginAndGetToken($user);

        $this->withToken($token)->postJson('/api/v1/houses', [
            'title'   => ' API 测试房源 两室一厅',
            'type'    => House::TYPE_SECOND,
            'price'   => 3000000,
        ])->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user_id', $user->id);

        // 全局 TrimStrings 中间件会裁剪首尾空格
        $this->assertDatabaseHas('houses', [
            'title'   => 'API 测试房源 两室一厅',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_update_others_house(): void
    {
        $owner   = UserFactory::new()->create();
        $attacker = UserFactory::new()->create();
        $house   = HouseFactory::new()->create(['user_id' => $owner->id]);
        $token   = $this->loginAndGetToken($attacker);

        $this->withToken($token)->putJson("/api/v1/houses/{$house->id}", [
            'title' => '越权修改',
        ])->assertNotFound();

        $this->assertDatabaseHas('houses', [
            'id'    => $house->id,
            'title' => $house->title,
        ]);
    }

    public function test_user_cannot_delete_others_house(): void
    {
        $owner    = UserFactory::new()->create();
        $attacker = UserFactory::new()->create();
        $house    = HouseFactory::new()->create(['user_id' => $owner->id]);
        $token    = $this->loginAndGetToken($attacker);

        $this->withToken($token)->deleteJson("/api/v1/houses/{$house->id}")
            ->assertNotFound();

        $this->assertDatabaseHas('houses', ['id' => $house->id, 'deleted_at' => null]);
    }

    public function test_user_can_update_own_house(): void
    {
        $user  = UserFactory::new()->create();
        $house = HouseFactory::new()->create(['user_id' => $user->id]);
        $token = $this->loginAndGetToken($user);

        $this->withToken($token)->putJson("/api/v1/houses/{$house->id}", [
            'title' => '本人修改后的标题',
        ])->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('houses', [
            'id'    => $house->id,
            'title' => '本人修改后的标题',
        ]);
    }

    public function test_update_cannot_change_house_owner(): void
    {
        $user  = UserFactory::new()->create();
        $other = UserFactory::new()->create();
        $house = HouseFactory::new()->create(['user_id' => $user->id]);
        $token = $this->loginAndGetToken($user);

        $this->withToken($token)->putJson("/api/v1/houses/{$house->id}", [
            'title'   => '尝试篡改归属',
            'user_id' => $other->id,
        ])->assertOk();

        $this->assertDatabaseHas('houses', [
            'id'      => $house->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_toggle_favorite(): void
    {
        $user  = UserFactory::new()->create();
        $house = HouseFactory::new()->create();
        $token = $this->loginAndGetToken($user);

        $this->withToken($token)->postJson("/api/v1/user/favorites/{$house->id}")
            ->assertOk()->assertJsonPath('success', true);

        $this->withToken($token)->getJson('/api/v1/user/favorites')
            ->assertOk()
            ->assertJsonCount(1, 'data.data');

        // 再次调用应取消收藏
        $this->withToken($token)->postJson("/api/v1/user/favorites/{$house->id}")
            ->assertOk();

        $this->withToken($token)->getJson('/api/v1/user/favorites')
            ->assertOk()
            ->assertJsonCount(0, 'data.data');
    }

    public function test_logout_revokes_token(): void
    {
        $user  = UserFactory::new()->create();
        $token = $this->loginAndGetToken($user);

        $this->withToken($token)->postJson('/api/v1/logout')
            ->assertOk()->assertJsonPath('success', true);

        // 同一测试内多次请求复用容器，Sanctum 的 RequestGuard 会缓存已认证用户，
        // 需重置守卫才能验证 token 确实已被撤销
        $this->app['auth']->forgetGuards();

        $this->withToken($token)->getJson('/api/v1/user')->assertStatus(401);
    }
}
