<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| RESTful API for HouseDeal - 公开接口无需认证
|
*/

// 公开 API
Route::group(['prefix' => 'v1'], function () {
    // 房源列表
    Route::get('houses', 'Api\HouseApiController@index');
    // 房源详情
    Route::get('houses/{id}', 'Api\HouseApiController@show');
    // 精选房源
    Route::get('houses/featured/list', 'Api\HouseApiController@featured');
    // 小区列表
    Route::get('communities', 'Api\CommunityApiController@index');
    // 小区详情
    Route::get('communities/{id}', 'Api\CommunityApiController@show');
    // 经纪人列表
    Route::get('agents', 'Api\AgentApiController@index');
});

// 需认证 API
Route::group(['prefix' => 'v1', 'middleware' => 'auth:api'], function () {
    // 当前用户信息
    Route::get('user', function (Request $request) {
        return $request->user();
    });
    // 用户房源
    Route::get('user/houses', 'Api\HouseApiController@myHouses');
    // 用户收藏
    Route::get('user/favorites', 'Api\UserApiController@favorites');
    Route::post('user/favorites/{id}', 'Api\UserApiController@toggleFavorite');
    // 看房预约
    Route::get('user/viewings', 'Api\UserApiController@viewings');
    Route::post('user/viewings', 'Api\UserApiController@storeViewing');
    // 消息
    Route::get('user/messages', 'Api\UserApiController@messages');
    Route::post('user/messages/{id}/read', 'Api\UserApiController@markMessageRead');
    // 发布房源
    Route::post('houses', 'Api\HouseApiController@store');
    Route::put('houses/{id}', 'Api\HouseApiController@update');
    Route::delete('houses/{id}', 'Api\HouseApiController@destroy');
});
