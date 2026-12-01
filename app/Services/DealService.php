<?php

namespace App\Services;

use App\Deal;
use App\House;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class DealService extends BaseService
{
    /**
     * 交易列表（带筛选）
     */
    public function search(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Deal::with('house', 'agent', 'buyer', 'seller');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['keyword'])) {
            $query->whereHas('house', function ($q) use ($filters) {
                $q->where('title', 'like', "%{$filters['keyword']}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * 最新交易
     */
    public function getLatest(int $limit = 5): Collection
    {
        return Deal::with('house')->latest()->limit($limit)->get();
    }

    /**
     * 交易详情（含关联）
     */
    public function getDetail(int $id): Deal
    {
        return Deal::with('house', 'agent', 'buyer', 'seller')->findOrFail($id);
    }

    /**
     * 更新交易状态（含房源状态联动）
     *
     * 交易状态流转：pending -> deposit -> contract -> done / canceled
     * 当交易完成时，房源状态自动改为 sold
     */
    public function updateStatus(int $dealId, string $status, $dealPrice = null): Deal
    {
        $deal = Deal::findOrFail($dealId);

        $updateData = ['status' => $status];
        if ($dealPrice !== null) {
            $updateData['deal_price'] = $dealPrice;
        }

        if ($status === Deal::STATUS_DONE) {
            $updateData['signed_at'] = now();
            $deal->house->update(['status' => House::STATUS_SOLD]);
        }

        $deal->update($updateData);
        return $deal;
    }

    /**
     * 删除交易记录
     */
    public function delete(int $dealId): bool
    {
        return Deal::findOrFail($dealId)->delete();
    }
}
