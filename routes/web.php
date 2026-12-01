<?php

use App\Http\Controllers\{
    CommunityController,
    HouseController,
    MessageController,
    OpenSourceController,
    UserController,
    ViewingController,
    Admin\AgentController as AdminAgentController,
    Admin\CommunityController as AdminCommunityController,
    Admin\DealController as AdminDealController,
    Admin\HouseController as AdminHouseController,
    Admin\IndexController as AdminIndexController,
    Admin\UserController as AdminUserController,
    Admin\ViewingController as AdminViewingController,
    Auth\ForgotPasswordController,
    Auth\LoginController,
    Auth\RegisterController,
    Auth\ResetPasswordController,
};

// 前台路由
Route::get('/', [HouseController::class, 'home'])->name('home');
Route::get('/houses', [HouseController::class, 'index'])->name('houses.index');
Route::get('/houses/{id}', [HouseController::class, 'show'])->name('houses.show');

// 小区/楼盘路由
Route::get('/communities', [CommunityController::class, 'index'])->name('communities.index');
Route::get('/communities/{id}', [CommunityController::class, 'show'])->name('communities.show');

// 认证路由（对应原 Auth::routes()）
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// 开源生态路由（借鉴 GVA：开源信息页 + 开源案例广场）
Route::get('/opensource', [OpenSourceController::class, 'info'])->name('opensource.info');
Route::get('/opensource/showcase', [OpenSourceController::class, 'showcase'])->name('opensource.showcase');

// 前台用户路由（需登录）
Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user/houses', [UserController::class, 'myHouses'])->name('user.houses');
    Route::get('/user/favorites', [UserController::class, 'favorites'])->name('user.favorites');
    Route::post('/user/favorites/{id}', [UserController::class, 'toggleFavorite'])->name('user.favorites.toggle');

    // 看房预约
    Route::get('/user/viewings', [UserController::class, 'viewings'])->name('user.viewings');
    Route::post('/user/viewings/{houseId}', [ViewingController::class, 'store'])->name('user.viewings.store');
    Route::post('/user/viewings/{id}/cancel', [ViewingController::class, 'cancel'])->name('user.viewings.cancel');

    // 消息中心
    Route::get('/user/messages', [UserController::class, 'messages'])->name('user.messages');
    Route::post('/user/messages/{id}/read', [MessageController::class, 'markAsRead'])->name('user.messages.read');
    Route::post('/user/messages/read-all', [MessageController::class, 'markAllAsRead'])->name('user.messages.readAll');

    Route::resource('user/houses', HouseController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->names('user.houses');
});

// 后台管理路由（需登录 + 管理员权限）
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('index', [AdminIndexController::class, 'index'])->name('admin.index');
    Route::resource('houses', AdminHouseController::class)->names('admin.houses');
    Route::resource('users', AdminUserController::class)->names('admin.users');
    Route::resource('agents', AdminAgentController::class)->names('admin.agents');
    Route::resource('deals', AdminDealController::class)->names('admin.deals');
    Route::resource('communities', AdminCommunityController::class)->names('admin.communities');
    Route::resource('viewings', AdminViewingController::class)->names('admin.viewings');
});
