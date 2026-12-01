<?php

namespace App\Providers;

use App\Services\AgentService;
use App\Services\CommunityService;
use App\Services\DashboardService;
use App\Services\DealService;
use App\Services\HouseService;
use App\Services\UserService;
use App\Services\ViewingService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // 全局注入站点品牌信息，供所有视图使用（通用模板：品牌可配置）
        view()->share('site', config('site'));
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Service 层绑定（接口 -> 实现）
        // 目前直接绑定具体类，后续可抽象接口实现解耦
        $this->app->singleton(HouseService::class);
        $this->app->singleton(UserService::class);
        $this->app->singleton(ViewingService::class);
        $this->app->singleton(DealService::class);
        $this->app->singleton(CommunityService::class);
        $this->app->singleton(AgentService::class);
        $this->app->singleton(DashboardService::class);
    }
}
