<?php

namespace App\Services;

use App\House;
use App\Message;
use App\Viewing;
use Illuminate\Pagination\LengthAwarePaginator;

class ViewingService extends BaseService
{
    /**
     * 用户的看房预约列表
     */
    public function listForUser(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return Viewing::where('user_id', $userId)
            ->with('house', 'agent')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * 创建看房预约 + 通知经纪人
     */
    public function create(array $data, int $userId): Viewing
    {
        $house = House::findOrFail($data['house_id']);

        $viewing = Viewing::create([
            'house_id'         => $house->id,
            'user_id'          => $userId,
            'agent_id'         => $house->agent_id,
            'name'             => $data['name'],
            'phone'            => $data['phone'],
            'appointment_time' => $data['appointment_time'],
            'remark'           => $data['remark'] ?? null,
            'status'           => Viewing::STATUS_PENDING,
        ]);

        $this->notifyAgent($house, $viewing, $userId, $data['name']);

        return $viewing;
    }

    /**
     * 取消预约（仅本人）
     */
    public function cancel(int $viewingId, int $userId): Viewing
    {
        $viewing = Viewing::where('user_id', $userId)->findOrFail($viewingId);
        $viewing->update(['status' => Viewing::STATUS_CANCELED]);
        return $viewing;
    }

    // --- private ---

    private function notifyAgent(House $house, Viewing $viewing, int $fromUserId, string $name): void
    {
        if (!$house->agent || !$house->agent->user_id) return;

        Message::create([
            'user_id'      => $house->agent->user_id,
            'from_user_id' => $fromUserId,
            'type'         => Message::TYPE_VIEWING,
            'title'        => '新的看房预约',
            'content'      => "用户 {$name} 预约了 {$house->title} 的看房，时间：{$viewing->appointment_time}",
            'link_url'     => route('houses.show', $house->id),
        ]);
    }
}
