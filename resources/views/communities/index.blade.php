@extends('layouts.app')
@section('title', '小区找房 - ' . config('site.name'))
@section('content')
<h1 class="text-2xl font-bold mb-6"><i class="fa fa-map-marker text-primary mr-2"></i>小区找房</h1>
@if($communities->isEmpty())
<div class="bg-white rounded-xl p-16 text-center shadow-sm"><i class="fa fa-search text-5xl text-gray-200 mb-4"></i><h3 class="text-lg text-gray-400">暂无小区数据</h3></div>
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($communities as $community)
    <a href="{{ route('communities.show', $community->id) }}" class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition group">
        <img src="{{ $community->cover_image ?? '/img/demo/gallery-boxed.jpg' }}" class="w-full h-40 object-cover group-hover:scale-105 transition duration-300">
        <div class="p-4">
            <h3 class="font-medium truncate group-hover:text-primary">{{ $community->name }}</h3>
            <p class="text-xs text-gray-500 mt-1"><i class="fa fa-map-marker mr-1"></i>{{ $community->city }} {{ $community->district }}</p>
            <div class="flex items-center justify-between mt-3">
                <span class="text-accent font-bold">{{ $community->formatted_avg_price }}</span>
                <span class="text-xs text-gray-400">{{ $community->total_houses ?? 0 }}户</span>
            </div>
        </div>
    </a>
    @endforeach
</div>
<div class="mt-6">{{ $communities->links() }}</div>
@endif
@endsection
