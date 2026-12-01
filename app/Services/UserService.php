<?php

namespace App\Services;

use App\House;
use App\Message;
use App\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService extends BaseService
{
    // ==================== 后台管理（Admin） ====================

    /**
     * 用户列表（带筛选）
     */
    public function search(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = User::query();

        if (!empty($filters['keyword'])) {
            $kw = $filters['keyword'];
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('email', 'like', "%{$kw}%")
                  ->orWhere('phone', 'like', "%{$kw}%");
            });
        }
        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * 按 ID 查找用户
     */
    public function getById(int $id): User
    {
        return User::findOrFail($id);
    }

    /**
     * 更新用户（后台允许改角色）
     */
    public function update(int $id, array $data): User
    {
        $user = User::findOrFail($id);
        $user->update($this->filterNulls($data));
        return $user;
    }

    /**
     * 删除用户（软删除）
     */
    public function delete(int $id): bool
    {
        return User::findOrFail($id)->delete();
    }

    // ==================== 前台（User Center） ====================

    /**
     * 用户仪表盘数据
     *
     * @return array
     */
    public function getDashboardData(User $user): array
    {
        return [
            'user'          => $user,
            'houseCount'    => $user->houses()->count(),
            'favoriteCount' => $user->favorites()->count(),
            'viewingCount'  => $user->viewings()->count(),
            'unreadCount'   => $user->unreadMessagesCount(),
            'recentHouses'  => $user->houses()->latest()->limit(5)->get(),
        ];
    }

    /**
     * 用户发布的房源
     */
    public function myHouses(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return $user->houses()->latest()->paginate($perPage);
    }

    /**
     * 用户收藏的房源
     */
    public function myFavorites(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return $user->favorites()->latest()->paginate($perPage);
    }

    /**
     * 收藏 / 取消收藏（toggle）
     *
     * @return bool  true=已收藏, false=已取消
     */
    public function toggleFavorite(User $user, int $houseId): bool
    {
        House::findOrFail($houseId);

        if ($user->favorites()->where('house_id', $houseId)->exists()) {
            $user->favorites()->detach($houseId);
            return false;
        }

        $user->favorites()->attach($houseId);
        return true;
    }

    /**
     * 用户消息列表
     */
    public function myMessages(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $user->messages()->with('fromUser')->latest()->paginate($perPage);
    }

    /**
     * 标记单条消息已读
     */
    public function markMessageRead(User $user, int $messageId): void
    {
        Message::where('user_id', $user->id)->findOrFail($messageId)
            ->update(['is_read' => true]);
    }

    /**
     * 全部标记已读
     */
    public function markAllMessagesRead(User $user): int
    {
        return Message::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}
