@extends('layouts.app')
@section('title', '消息中心 - ' . config('site.name'))
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold"><i class="fa fa-envelope text-primary mr-2"></i>消息中心</h1>
    <form action="{{ route('user.messages.readAll') }}" method="POST">{{ csrf_field() }}<button class="text-sm text-primary hover:underline"><i class="fa fa-check-double mr-1"></i>全部已读</button></form>
</div>
@if($messages->isEmpty())
<div class="bg-white rounded-xl p-16 text-center shadow-sm"><i class="fa fa-envelope-o text-5xl text-gray-200 mb-4"></i><h3 class="text-lg text-gray-400">暂无消息</h3></div>
@else
<div class="space-y-3">
    @foreach($messages as $message)
    <div class="bg-white rounded-xl p-4 shadow-sm {{ $message->is_read ? '' : 'border-l-4 border-primary' }}">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-2">
                    @if(!$message->is_read)<span class="w-2 h-2 bg-accent rounded-full"></span>@endif
                    <h3 class="font-medium {{ $message->is_read ? 'text-gray-600' : 'text-gray-900' }}">{{ $message->title }}</h3>
                </div>
                <p class="text-sm text-gray-500 mt-1">{{ $message->content }}</p>
                <div class="text-xs text-gray-400 mt-2">{{ $message->created_at->diffForHumans() }}</div>
            </div>
            @if($message->link_url)<a href="{{ $message->link_url }}" class="text-sm text-primary hover:underline ml-4">查看</a>@endif
        </div>
    </div>
    @endforeach
</div>
<div class="mt-6">{{ $messages->links() }}</div>
@endif
@endsection
