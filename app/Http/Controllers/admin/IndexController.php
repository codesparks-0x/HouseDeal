<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;

class IndexController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * 后台数据仪表盘.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $stats        = $this->dashboardService->getStats();
        $recentHouses = $this->dashboardService->getRecentHouses(5);
        $recentDeals  = $this->dashboardService->getRecentDeals(5);

        return view('admin.index', compact('stats', 'recentHouses', 'recentDeals'));
    }
}
