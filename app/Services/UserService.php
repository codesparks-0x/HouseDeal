<?php

namespace App\Services;

use App\House;
use App\Message;
use App\User;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService extends BaseService
{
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
