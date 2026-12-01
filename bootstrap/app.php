<?php

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| Laravel 11 应用骨架：路由、中间件、异常处理全部集中在此文件配置，
| 替代旧版的 Http/Console Kernel 与 Exceptions/Handler。
|
*/

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 自研路由中间件别名
        $middleware->alias([
            'admin' => \App\Http\Middleware\CheckAdmin::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // API 请求未认证时返回 JSON 401，页面请求跳转登录页（L11 默认行为已满足）
    })->create();
