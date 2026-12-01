<?php

namespace App\Providers;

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
        //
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
    }
}
