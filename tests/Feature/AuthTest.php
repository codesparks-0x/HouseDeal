<?php

namespace Tests\Feature;

use App\User;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_see_login_page(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_guest_can_see_register_page(): void
    {
        $this->get('/register')->assertOk();
    }

    public function test_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name'              => '张三',
            'email'             => 'zhangsan@example.com',
            'password'          => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/user/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'zhangsan@example.com',
            'role'  => User::ROLE_USER,
        ]);
        $this->assertAuthenticatedAs(User::where('email', 'zhangsan@example.com')->first());
    }

    public function test_register_requires_password_confirmation(): void
    {
        $this->from('/register')->post('/register', [
            'name'     => '李四',
            'email'    => 'lisi@example.com',
            'password' => 'secret123',
        ])->assertSessionHasErrors(['password']);

        $this->assertDatabaseMissing('users', ['email' => 'lisi@example.com']);
    }

    public function test_register_rejects_duplicate_email(): void
    {
        UserFactory::new()->create(['email' => 'dup@example.com']);

        $this->post('/register', [
            'name'     => '王五',
            'email'    => 'dup@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors(['email']);
    }

    public function test_user_can_login(): void
    {
        $user = UserFactory::new()->create(['email' => 'user@example.com']);

        $response = $this->post('/login', [
            'email'    => 'user@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin/index');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        UserFactory::new()->create(['email' => 'user@example.com']);

        $this->from('/login')->post('/login', [
            'email'    => 'user@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = UserFactory::new()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_user_center(): void
    {
        $this->get('/user/dashboard')->assertRedirect(route('login'));
    }
}
