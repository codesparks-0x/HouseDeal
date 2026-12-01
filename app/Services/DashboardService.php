<?php

namespace App\Services;

use App\Agent;
use App\Deal;
use App\House;
use App\User;
use Illuminate\Database\Eloquent\Collection;

class DashboardService extends BaseService
{
    protected $houseService;
    protected $dealService;

    public function __construct(HouseService $houseService, DealService $dealService)
    {
        $this->houseService = $houseService;
        $this->dealService  = $dealService;
    }

    /**
     * 仪表盘统计数字
     */
    public function getStats(): array
    {
        return [
            'house_count'   => House::count(),
            'user_count'    => User::count(),
            'agent_count'   => Agent::count(),
            'deal_count'    => Deal::count(),
            'pending_deals' => Deal::where('status', Deal::STATUS_PENDING)->count(),
            'done_deals'    => Deal::where('status', Deal::STATUS_DONE)->count(),
        ];
    }

    /**
     * 最新房源
     */
    public function getRecentHouses(int $limit = 5): Collection
    {
        return $this->houseService->getLatest($limit);
    }

    /**
     * 最新交易
     */
    public function getRecentDeals(int $limit = 5): Collection
    {
        return $this->dealService->getLatest($limit);
    }
}
