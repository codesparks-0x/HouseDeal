@extends('layouts.app')
@section('title', '房源列表 - ' . config('site.name'))

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold"><i class="fa fa-th-large text-primary mr-2"></i>房源列表</h1>
    <span class="text-sm text-gray-500">共 {{ $houses->total() }} 套房源</span>
</div>

<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form action="{{ route('houses.index') }}" method="GET" class="flex flex-wrap gap-3 items-center">
        <input type="hidden" name="type" value="{{ request('type') }}">
        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="关键词..." class="flex-1 min-w-[200px] px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary">
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-sm"><option value="">全部状态</option><option value="sale" {{ request('status') == 'sale' ? 'selected' : '' }}>在售</option><option value="rent" {{ request('status') == 'rent' ? 'selected' : '' }}>在租</option><option value="sold" {{ request('status') == 'sold' ? 'selected' : '' }}>已售</option></select>
        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="最低价(万)" class="w-28 px-3 py-2 border border-gray-200 rounded-lg text-sm">
        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="最高价(万)" class="w-28 px-3 py-2 border border-gray-200 rounded-lg text-sm">
        <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg text-sm hover:bg-primary-dark transition"><i class="fa fa-filter mr-1"></i>筛选</button>
        <a href="{{ route('houses.index') }}" class="text-sm text-gray-500 hover:text-primary px-3 py-2">重置</a>
    </form>
</div>

@if($houses->isEmpty())
<div class="bg-white rounded-xl p-16 text-center shadow-sm"><i class="fa fa-search text-5xl text-gray-200 mb-4"></i><h3 class="text-lg font-medium text-gray-400">暂无符合条件的房源</h3><p class="text-sm text-gray-400 mt-2">请调整筛选条件后重试</p></div>
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @foreach($houses as $house)
    <a href="{{ route('houses.show', $house->id) }}" class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition group">
        <div class="relative overflow-hidden">
            <img src="{{ $house->cover }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
            @if($house->is_featured)<span class="absolute top-2 left-2 bg-accent text-white text-xs px-2 py-1 rounded">精选</span>@endif
            @if($house->status === 'sold')<span class="absolute top-2 right-2 bg-gray-700 text-white text-xs px-2 py-1 rounded">已售</span>@endif
        </div>
        <div class="p-4">
            <h3 class="font-medium truncate group-hover:text-primary transition">{{ $house->title }}</h3>
            <p class="text-xs text-gray-500 mt-1 truncate"><i class="fa fa-map-marker mr-1"></i>{{ $house->city ?? '' }} {{ $house->district ?? '' }}</p>
            <div class="flex items-end justify-between mt-3">
                <span class="text-accent font-bold text-lg">{{ $house->type === 'rent' ? number_format($house->rent_price) . ' 元/月' : $house->formatted_price }}</span>
                <span class="text-xs text-gray-400">{{ $house->area }}㎡</span>
            </div>
            <div class="flex gap-1.5 mt-2 flex-wrap">
                <span class="text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $house->room_layout }}</span>
                @if($house->orientation)<span class="text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $house->orientation }}</span>@endif
                @if($house->decoration)<span class="text-xs bg-gray-100 px-2 py-0.5 rounded">{{ $house->decoration }}</span>@endif
            </div>
            <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-50">
                <span class="text-xs text-gray-400">{{ $house->created_at->diffForHumans() }}</span>
                <span class="text-xs text-gray-400"><i class="fa fa-eye mr-1"></i>{{ $house->view_count ?? 0 }}</span>
            </div>
        </div>
    </a>
    @endforeach
</div>
<div class="mt-6">{{ $houses->links() }}</div>
@endif
@endsection
