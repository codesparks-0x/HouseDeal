@extends('layouts.app')
@section('title', '个人中心 - ' . config('site.name'))
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
<div class="lg:col-span-1">
    <div class="bg-white rounded-xl p-6 shadow-sm text-center">
        <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&size=80' }}" class="w-20 h-20 rounded-full mx-auto mb-3">
        <h3 class="font-medium">{{ $user->name }}</h3>
        <p class="text-xs text-gray-500">{{ $user->email }}</p>
        <div class="mt-2">
            @if($user->isAdmin())<span class="bg-red-100 text-red-600 text-xs px-2 py-1 rounded">管理员</span>@elseif($user->isAgent())<span class="bg-yellow-100 text-yellow-600 text-xs px-2 py-1 rounded">经纪人</span>@else<span class="bg-blue-100 text-blue-600 text-xs px-2 py-1 rounded">普通用户</span>@endif
        </div>
        <div class="mt-4 space-y-1 text-left">
            <a href="{{ route('user.dashboard') }}" class="block px-4 py-2 rounded-lg text-sm {{ request()->routeIs('user.dashboard') ? 'bg-primary-light text-primary' : 'text-gray-600 hover:bg-gray-50' }}"><i class="fa fa-tachometer w-4"></i> 个人中心</a>
            <a href="{{ route('user.houses') }}" class="block px-4 py-2 rounded-lg text-sm {{ request()->routeIs('user.houses') ? 'bg-primary-light text-primary' : 'text-gray-600 hover:bg-gray-50' }}"><i class="fa fa-th-list w-4"></i> 我的房源</a>
            <a href="{{ route('user.favorites') }}" class="block px-4 py-2 rounded-lg text-sm {{ request()->routeIs('user.favorites') ? 'bg-primary-light text-primary' : 'text-gray-600 hover:bg-gray-50' }}"><i class="fa fa-heart w-4"></i> 我的收藏</a>
            <a href="{{ route('user.viewings') }}" class="block px-4 py-2 rounded-lg text-sm {{ request()->routeIs('user.viewings') ? 'bg-primary-light text-primary' : 'text-gray-600 hover:bg-gray-50' }}"><i class="fa fa-calendar w-4"></i> 看房预约</a>
            <a href="{{ route('user.messages') }}" class="block px-4 py-2 rounded-lg text-sm {{ request()->routeIs('user.messages') ? 'bg-primary-light text-primary' : 'text-gray-600 hover:bg-gray-50' }}"><i class="fa fa-envelope w-4"></i> 消息中心</a>
        </div>
    </div>
</div>
<div class="lg:col-span-3 space-y-6">
    <h1 class="text-2xl font-bold"><i class="fa fa-tachometer text-primary mr-2"></i>个人中心</h1>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-5 shadow-sm"><div class="text-3xl font-bold text-primary">{{ $houseCount }}</div><div class="text-sm text-gray-500 mt-1">我的房源</div></div>
        <div class="bg-white rounded-xl p-5 shadow-sm"><div class="text-3xl font-bold text-accent">{{ $favoriteCount }}</div><div class="text-sm text-gray-500 mt-1">我的收藏</div></div>
        <div class="bg-white rounded-xl p-5 shadow-sm"><div class="text-3xl font-bold text-green-500">{{ $user->viewings()->count() }}</div><div class="text-sm text-gray-500 mt-1">看房预约</div></div>
        <div class="bg-white rounded-xl p-5 shadow-sm"><div class="text-3xl font-bold text-purple-500">{{ $user->unreadMessagesCount() }}</div><div class="text-sm text-gray-500 mt-1">未读消息</div></div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold"><i class="fa fa-th-large text-primary mr-2"></i>最近发布的房源</h2>
            <a href="{{ route('user.houses.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-dark transition"><i class="fa fa-plus mr-1"></i>发布房源</a>
        </div>
        @if($recentHouses->isEmpty())<p class="text-center text-gray-400 py-8">暂未发布房源，<a href="{{ route('user.houses.create') }}" class="text-primary">立即发布</a></p>
        @else
        <div class="space-y-3">
            @foreach($recentHouses as $house)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div><a href="{{ route('houses.show', $house->id) }}" class="font-medium hover:text-primary">{{ $house->title }}</a><div class="text-xs text-gray-500 mt-0.5">{{ $house->formatted_price }} · {{ $house->status_label }} · {{ $house->created_at->format('Y-m-d') }}</div></div>
                <a href="{{ route('user.houses.edit', $house->id) }}" class="text-sm text-primary hover:underline">编辑</a>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
</div>
@endsection
