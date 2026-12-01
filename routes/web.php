<?php

// 前台路由
Route::get('/', 'HouseController@home')->name('home');
Route::get('/houses', 'HouseController@index')->name('houses.index');
Route::get('/houses/{id}', 'HouseController@show')->name('houses.show');

// 小区/楼盘路由
Route::get('/communities', 'CommunityController@index')->name('communities.index');
Route::get('/communities/{id}', 'CommunityController@show')->name('communities.show');

// 认证路由
Auth::routes();

// 前台用户路由（需登录）
Route::middleware('auth')->group(function () {
    Route::get('/user/dashboard', 'UserController@dashboard')->name('user.dashboard');
    Route::get('/user/houses', 'UserController@myHouses')->name('user.houses');
    Route::get('/user/favorites', 'UserController@favorites')->name('user.favorites');
    Route::post('/user/favorites/{id}', 'UserController@toggleFavorite')->name('user.favorites.toggle');

    // 看房预约
    Route::get('/user/viewings', 'UserController@viewings')->name('user.viewings');
    Route::post('/user/viewings/{houseId}', 'ViewingController@store')->name('user.viewings.store');
    Route::post('/user/viewings/{id}/cancel', 'ViewingController@cancel')->name('user.viewings.cancel');

    // 消息中心
    Route::get('/user/messages', 'UserController@messages')->name('user.messages');
    Route::post('/user/messages/{id}/read', 'MessageController@markAsRead')->name('user.messages.read');
    Route::post('/user/messages/read-all', 'MessageController@markAllAsRead')->name('user.messages.readAll');

    Route::resource('user/houses', 'HouseController', ['only' => ['create', 'store', 'edit', 'update', 'destroy'], 'names' => 'user.houses']);
});

// 后台管理路由（需登录 + 管理员权限）
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin'], 'namespace' => 'Admin'], function () {
    Route::get('index', 'IndexController@index')->name('admin.index');
    Route::resource('houses', 'HouseController', ['names' => 'admin.houses']);
    Route::resource('users', 'UserController', ['names' => 'admin.users']);
    Route::resource('agents', 'AgentController', ['names' => 'admin.agents']);
    Route::resource('deals', 'DealController', ['names' => 'admin.deals']);
    Route::resource('communities', 'CommunityController', ['names' => 'admin.communities']);
    Route::resource('viewings', 'ViewingController', ['names' => 'admin.viewings']);
});
