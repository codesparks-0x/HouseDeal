@extends('layouts.app')
@section('title', config('site.name') . ' - ' . config('site.title'))

@section('content')
<div class="bg-gradient-to-br from-primary via-primary-dark to-gray-900 text-white rounded-2xl p-10 md:p-16 mb-8 relative overflow-hidden">
    <div class="relative z-10 max-w-2xl">
        <h1 class="text-3xl md:text-5xl font-bold mb-4">找到您的理想家园</h1>
        <p class="text-lg text-white/80 mb-6">海量真实房源 · 专业经纪人 · 透明交易流程</p>
        <div class="flex gap-4 flex-wrap">
            <a href="{{ route('houses.index') }}" class="bg-white text-primary px-6 py-3 rounded-xl font-medium hover:bg-gray-100 transition shadow-lg">浏览全部房源</a>
            @if (auth()->check())<a href="{{ route('user.houses.create') }}" class="bg-accent text-white px-6 py-3 rounded-xl font-medium hover:bg-orange-600 transition shadow-lg"><i class="fa fa-plus mr-1"></i> 发布房源</a>
            @else<a href="{{ route('register') }}" class="bg-accent text-white px-6 py-3 rounded-xl font-medium hover:bg-orange-600 transition shadow-lg">免费注册</a>@endif
        </div>
    </div>
    <i class="fa fa-building-o absolute right-10 top-1/2 -translate-y-1/2 text-[300px] opacity-10 hidden md:block"></i>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <a href="{{ route('houses.index', ['type' => 'second']) }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition text-center group">
        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-100 transition"><i class="fa fa-home text-2xl text-primary"></i></div>
        <h3 class="font-medium">二手房</h3><p class="text-xs text-gray-500 mt-1">精选真房源</p>
    </a>
    <a href="{{ route('houses.index', ['type' => 'new']) }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition text-center group">
        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-green-100 transition"><i class="fa fa-building text-2xl text-green-500"></i></div>
        <h3 class="font-medium">新房</h3><p class="text-xs text-gray-500 mt-1">楼盘开盘</p>
    </a>
    <a href="{{ route('houses.index', ['type' => 'rent']) }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition text-center group">
        <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-orange-100 transition"><i class="fa fa-key text-2xl text-accent"></i></div>
        <h3 class="font-medium">租房</h3><p class="text-xs text-gray-500 mt-1">拎包入住</p>
    </a>
    <a href="{{ route('communities.index') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition text-center group">
        <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-100 transition"><i class="fa fa-map-marker text-2xl text-purple-500"></i></div>
        <h3 class="font-medium">小区找房</h3><p class="text-xs text-gray-500 mt-1">地图模式</p>
    </a>
</div>

@if($featured->isNotEmpty())
<div class="mb-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold"><i class="fa fa-star text-accent mr-2"></i>精选房源</h2>
        <a href="{{ route('houses.index') }}" class="text-sm text-primary hover:underline">查看更多 <i class="fa fa-arrow-right ml-1"></i></a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($featured as $house)
        <a href="{{ route('houses.show', $house->id) }}" class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition group">
            <div class="relative overflow-hidden">
                <img src="{{ $house->cover }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                <span class="absolute top-2 left-2 bg-accent text-white text-xs px-2 py-1 rounded">精选</span>
                @if($house->status === 'sold')<span class="absolute top-2 right-2 bg-gray-700 text-white text-xs px-2 py-1 rounded">已售</span>@endif
            </div>
            <div class="p-4">
                <h3 class="font-medium truncate group-hover:text-primary transition">{{ $house->title }}</h3>
                <p class="text-xs text-gray-500 mt-1 truncate"><i class="fa fa-map-marker mr-1"></i>{{ $house->city ?? '' }} {{ $house->district ?? '' }}</p>
                <div class="flex items-end justify-between mt-3">
                    <span class="text-accent font-bold text-lg">{{ $house->type === 'rent' ? number_format($house->rent_price) . ' 元/月' : $house->formatted_price }}</span>
                    <span class="text-xs text-gray-400">{{ $house->area }}㎡</span>
                </div>
                <div class="flex gap-1.5 mt-2">
                    <span class="text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $house->room_layout }}</span>
                    @if($house->orientation)<span class="text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $house->orientation }}</span>@endif
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endif

<div class="mb-8">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-bold"><i class="fa fa-clock-o text-primary mr-2"></i>最新房源</h2>
        <a href="{{ route('houses.index') }}" class="text-sm text-primary hover:underline">查看全部 <i class="fa fa-arrow-right ml-1"></i></a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($houses as $house)
        <a href="{{ route('houses.show', $house->id) }}" class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition group">
            <div class="relative overflow-hidden">
                <img src="{{ $house->cover }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                @if($house->is_featured)<span class="absolute top-2 left-2 bg-accent text-white text-xs px-2 py-1 rounded">精选</span>@endif
            </div>
            <div class="p-4">
                <h3 class="font-medium truncate group-hover:text-primary transition">{{ $house->title }}</h3>
                <p class="text-xs text-gray-500 mt-1 truncate"><i class="fa fa-map-marker mr-1"></i>{{ $house->city ?? '' }} {{ $house->district ?? '' }}</p>
                <div class="flex items-end justify-between mt-3">
                    <span class="text-accent font-bold text-lg">{{ $house->type === 'rent' ? number_format($house->rent_price) . ' 元/月' : $house->formatted_price }}</span>
                    <span class="text-xs text-gray-400">{{ $house->area }}㎡</span>
                </div>
                <div class="flex gap-1.5 mt-2">
                    <span class="text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $house->room_layout }}</span>
                    <span class="text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $house->type_label }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>

<div class="bg-white rounded-2xl p-8 shadow-sm">
    <h2 class="text-xl font-bold text-center mb-8">为什么选择 {{ config('site.name') }}</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="text-center">
            <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-3"><i class="fa fa-shield text-2xl text-primary"></i></div>
            <h3 class="font-medium text-sm">真房源验证</h3><p class="text-xs text-gray-500 mt-1">实地勘察</p>
        </div>
        <div class="text-center">
            <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center mx-auto mb-3"><i class="fa fa-users text-2xl text-green-500"></i></div>
            <h3 class="font-medium text-sm">专业经纪人</h3><p class="text-xs text-gray-500 mt-1">持证上岗</p>
        </div>
        <div class="text-center">
            <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center mx-auto mb-3"><i class="fa fa-file-text-o text-2xl text-accent"></i></div>
            <h3 class="font-medium text-sm">透明交易</h3><p class="text-xs text-gray-500 mt-1">流程清晰</p>
        </div>
        <div class="text-center">
            <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center mx-auto mb-3"><i class="fa fa-heart-o text-2xl text-purple-500"></i></div>
            <h3 class="font-medium text-sm">收藏关注</h3><p class="text-xs text-gray-500 mt-1">随时查看</p>
        </div>
    </div>
</div>
@endsection
