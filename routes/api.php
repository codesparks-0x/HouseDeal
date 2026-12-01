<?php

use App\Http\Controllers\Api\AgentApiController;
use App\Http\Controllers\Api\CommunityApiController;
use App\Http\Controllers\Api\HouseApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| RESTful API for HouseDeal - 公开接口无需认证
| 认证方式：Sanctum Bearer Token（POST /api/v1/login 签发）
|
*/

// 公开 API
Route::prefix('v1')->group(function () {
    // 登录签发 token
    Route::post('login', [UserApiController::class, 'login'])->middleware('throttle:10,1');

    // 房源列表
    Route::get('houses', [HouseApiController::class, 'index']);
    // 房源详情
    Route::get('houses/{id}', [HouseApiController::class, 'show']);
    // 精选房源
    Route::get('houses/featured/list', [HouseApiController::class, 'featured']);
    // 小区列表
    Route::get('communities', [CommunityApiController::class, 'index']);
    // 小区详情
    Route::get('communities/{id}', [CommunityApiController::class, 'show']);
    // 经纪人列表
    Route::get('agents', [AgentApiController::class, 'index']);
});

// 需认证 API（Sanctum）
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // 退出登录（撤销当前 token）
    Route::post('logout', [UserApiController::class, 'logout']);

    // 当前用户信息
    Route::get('user', fn (Request $request) => $request->user());

    // 用户房源
    Route::get('user/houses', [HouseApiController::class, 'myHouses']);
    // 用户收藏
    Route::get('user/favorites', [UserApiController::class, 'favorites']);
    Route::post('user/favorites/{id}', [UserApiController::class, 'toggleFavorite']);
    // 看房预约
    Route::get('user/viewings', [UserApiController::class, 'viewings']);
    Route::post('user/viewings', [UserApiController::class, 'storeViewing']);
    // 消息
    Route::get('user/messages', [UserApiController::class, 'messages']);
    Route::post('user/messages/{id}/read', [UserApiController::class, 'markMessageRead']);
    // 发布房源
    Route::post('houses', [HouseApiController::class, 'store']);
    Route::put('houses/{id}', [HouseApiController::class, 'update']);
    Route::delete('houses/{id}', [HouseApiController::class, 'destroy']);
});
