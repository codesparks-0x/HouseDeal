@extends('layouts.app')
@section('title', $community->name . ' - ' . config('site.name'))
@section('content')
<div class="bg-white rounded-xl overflow-hidden shadow-sm mb-6">
    <img src="{{ $community->cover_image ?? '/img/demo/gallery-boxed.jpg' }}" class="w-full h-64 object-cover">
    <div class="p-6">
        <h1 class="text-2xl font-bold">{{ $community->name }}</h1>
        <p class="text-gray-500 mt-1"><i class="fa fa-map-marker mr-1"></i>{{ $community->city }} {{ $community->district }} {{ $community->address }}</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500">均价</div><div class="font-medium text-accent">{{ $community->formatted_avg_price }}</div></div>
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500">建成年份</div><div class="font-medium">{{ $community->build_year ?? '-' }}</div></div>
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500">开发商</div><div class="font-medium text-sm">{{ $community->developer ?? '-' }}</div></div>
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500">绿化率</div><div class="font-medium">{{ $community->green_rate }}%</div></div>
        </div>
    </div>
</div>
@if($community->houses->isNotEmpty())
<div class="bg-white rounded-xl p-6 shadow-sm">
    <h2 class="text-lg font-bold mb-4"><i class="fa fa-th text-primary mr-2"></i>在售房源 ({{ $community->houses->count() }})</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($community->houses as $house)
        <a href="{{ route('houses.show', $house->id) }}" class="border border-gray-100 rounded-xl p-4 hover:shadow-md transition group">
            <h3 class="font-medium truncate group-hover:text-primary">{{ $house->title }}</h3>
            <p class="text-xs text-gray-500 mt-1">{{ $house->room_layout }} · {{ $house->area }}㎡ · {{ $house->orientation ?? '' }}</p>
            <span class="text-accent font-bold mt-2 block">{{ $house->formatted_price }}</span>
        </a>
        @endforeach
    </div>
</div>
@endif
@endsection
