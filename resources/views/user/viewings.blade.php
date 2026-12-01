@extends('layouts.app')
@section('title', '看房预约 - ' . config('site.name'))
@section('content')
<h1 class="text-2xl font-bold mb-6"><i class="fa fa-calendar text-primary mr-2"></i>看房预约</h1>
@if($viewings->isEmpty())
<div class="bg-white rounded-xl p-16 text-center shadow-sm"><i class="fa fa-calendar text-5xl text-gray-200 mb-4"></i><h3 class="text-lg text-gray-400">暂无看房预约</h3><a href="{{ route('houses.index') }}" class="inline-block mt-4 bg-primary text-white px-6 py-2 rounded-lg text-sm">浏览房源</a></div>
@else
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3 text-sm font-medium text-gray-600">房源</th><th class="text-left px-4 py-3 text-sm font-medium text-gray-600">预约时间</th><th class="text-left px-4 py-3 text-sm font-medium text-gray-600">状态</th><th class="text-left px-4 py-3 text-sm font-medium text-gray-600">操作</th></tr></thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($viewings as $viewing)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3"><a href="{{ route('houses.show', $viewing->house_id) }}" class="text-primary hover:underline">{{ $viewing->house->title ?? '-' }}</a></td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ $viewing->appointment_time->format('Y-m-d H:i') }}</td>
                <td class="px-4 py-3">
                    @if($viewing->status === 'pending')<span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded">{{ $viewing->status_label }}</span>
                    @elseif($viewing->status === 'confirmed')<span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded">{{ $viewing->status_label }}</span>
                    @elseif($viewing->status === 'completed')<span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded">{{ $viewing->status_label }}</span>
                    @else<span class="bg-gray-100 text-gray-500 text-xs px-2 py-1 rounded">{{ $viewing->status_label }}</span>@endif
                </td>
                <td class="px-4 py-3">
                    @if($viewing->status === 'pending' || $viewing->status === 'confirmed')
                    <form action="{{ route('user.viewings.cancel', $viewing->id) }}" method="POST" style="display:inline" onsubmit="return confirm('确定取消？')">{{ csrf_field() }}<button class="text-red-500 text-sm hover:underline">取消</button></form>
                    @else<span class="text-gray-300 text-sm">-</span>@endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $viewings->links() }}</div>
@endif
@endsection
