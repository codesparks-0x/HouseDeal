@extends('layouts.app')

@section('title', '开源案例广场 - ' . config('site.name'))

@section('content')
<div class="bg-gradient-to-br from-primary to-primary-dark rounded-2xl text-white p-8 md:p-10 mb-8 relative overflow-hidden">
    <div class="absolute -right-6 -bottom-6 opacity-10"><i class="fa fa-th-large text-[140px]"></i></div>
    <div class="relative">
        <h1 class="text-2xl md:text-3xl font-bold mb-2"><i class="fa fa-th-large mr-2"></i>开源案例广场</h1>
        <p class="text-white/85 text-sm md:text-base">这些站点均基于 {{ config('site.name') }} 开源模板部署或二次开发。你也在用？欢迎提交案例，让更多人看到你的作品。</p>
        <div class="flex flex-wrap gap-3 mt-5">
            @if($github)
            <a href="{{ $github }}/issues/new?template=showcase.md" target="_blank" rel="noopener" class="bg-white text-primary font-medium px-5 py-2.5 rounded-lg text-sm hover:bg-primary-light transition"><i class="fa fa-plus mr-1.5"></i>提交我的案例</a>
            @endif
            <a href="{{ route('opensource.info') }}" class="bg-white/15 backdrop-blur border border-white/30 text-white px-5 py-2.5 rounded-lg text-sm hover:bg-white/25 transition"><i class="fa fa-info-circle mr-1.5"></i>了解本开源项目</a>
        </div>
    </div>
</div>

@if($featured->isNotEmpty())
<h2 class="text-lg font-bold mb-4"><i class="fa fa-star text-accent mr-2"></i>精选案例</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-10">
    @foreach($featured as $case)
    <div class="bg-white rounded-xl shadow-sm hover:shadow-xl transition overflow-hidden flex">
        <div class="w-28 bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center shrink-0">
            <i class="fa fa-home text-white text-4xl"></i>
        </div>
        <div class="p-5 flex-1">
            <div class="flex items-start justify-between gap-2">
                <h3 class="font-bold">{{ $case->title }}</h3>
                @if($case->is_official)
                <span class="bg-primary text-white text-[10px] px-2 py-0.5 rounded-full shrink-0">官方</span>
                @endif
            </div>
            <p class="text-xs text-gray-500 mt-1">by {{ $case->author }} · {{ $case->industry }}</p>
            <p class="text-sm text-gray-600 mt-2 leading-relaxed">{{ $case->description }}</p>
            <div class="flex flex-wrap gap-1.5 mt-3">
                @foreach($case->highlights ?? [] as $h)
                <span class="bg-gray-bg text-gray-600 text-xs px-2 py-0.5 rounded">{{ $h }}</span>
                @endforeach
            </div>
            <div class="flex items-center gap-3 mt-3 text-xs">
                @if($case->url)
                <a href="{{ $case->url }}" target="_blank" rel="noopener" class="text-primary hover:underline"><i class="fa fa-external-link mr-1"></i>访问站点</a>
                @endif
                @if($case->github)
                <a href="{{ $case->github }}" target="_blank" rel="noopener" class="text-gray-500 hover:text-primary"><i class="fa fa-github mr-1"></i>源码</a>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

<h2 class="text-lg font-bold mb-4"><i class="fa fa-th-large text-primary mr-2"></i>全部案例 <span class="text-sm text-gray-400 font-normal">（{{ $cases->count() }}）</span></h2>
@if($cases->isEmpty())
<div class="bg-white rounded-xl p-16 text-center shadow-sm">
    <i class="fa fa-th-large text-5xl text-gray-200 mb-4"></i>
    <h3 class="text-lg text-gray-400">还没有案例，期待第一个由你提交</h3>
</div>
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($cases as $case)
    <div class="bg-white rounded-xl shadow-sm hover:shadow-xl transition overflow-hidden group">
        <div class="h-32 bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center relative">
            <i class="fa fa-building text-white/80 text-4xl group-hover:scale-110 transition"></i>
            @if($case->is_official)
            <span class="absolute top-2 right-2 bg-white/90 text-primary text-[10px] px-2 py-0.5 rounded-full">官方</span>
            @endif
        </div>
        <div class="p-4">
            <h3 class="font-medium truncate group-hover:text-primary">{{ $case->title }}</h3>
            <p class="text-xs text-gray-500 mt-1">{{ $case->industry }} · by {{ $case->author }}</p>
            <p class="text-xs text-gray-600 mt-2 leading-relaxed line-clamp-2">{{ $case->description }}</p>
            <div class="flex items-center gap-3 mt-3 text-xs">
                @if($case->url)
                <a href="{{ $case->url }}" target="_blank" rel="noopener" class="text-primary hover:underline"><i class="fa fa-external-link mr-1"></i>站点</a>
                @endif
                @if($case->github)
                <a href="{{ $case->github }}" target="_blank" rel="noopener" class="text-gray-500 hover:text-primary"><i class="fa fa-github mr-1"></i>源码</a>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

<div class="bg-primary-light rounded-xl p-6 mt-10 text-center">
    <h3 class="font-bold text-primary mb-1"><i class="fa fa-handshake-o mr-2"></i>开源共建，回馈社区</h3>
    <p class="text-xs text-gray-500">案例收录遵循 GVA 社区惯例：通过 GitHub Issue 提交站点地址与截图，管理员审核后展示。二次开发的项目建议按 MIT 协议开源回馈。</p>
</div>
@endsection
