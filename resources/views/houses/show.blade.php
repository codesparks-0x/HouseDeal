@extends('layouts.app')
@section('title', $house->title . ' - ' . config('site.name'))

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<div class="lg:col-span-2 space-y-6">
    <div class="bg-white rounded-xl overflow-hidden shadow-sm">
        <img src="{{ $house->cover }}" class="w-full h-96 object-cover">
        @if(is_array($house->images) && count($house->images) > 1)
        <div class="flex gap-2 p-4 overflow-x-auto">
            @foreach($house->images as $img)<img src="{{ $img }}" class="w-24 h-24 object-cover rounded-lg cursor-pointer hover:opacity-80 transition flex-shrink-0">@endforeach
        </div>
        @endif
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm">
        <h2 class="text-lg font-bold mb-4"><i class="fa fa-info-circle text-primary mr-2"></i>房源信息</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500 mb-1">户型</div><div class="font-medium">{{ $house->room_layout }}</div></div>
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500 mb-1">面积</div><div class="font-medium">{{ $house->area }}㎡</div></div>
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500 mb-1">朝向</div><div class="font-medium">{{ $house->orientation ?? '-' }}</div></div>
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500 mb-1">楼层</div><div class="font-medium">{{ $house->floor ?? '-' }}/{{ $house->total_floor ?? '-' }}</div></div>
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500 mb-1">装修</div><div class="font-medium">{{ $house->decoration ?? '-' }}</div></div>
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500 mb-1">类型</div><div class="font-medium">{{ $house->type_label }}</div></div>
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500 mb-1">单价</div><div class="font-medium text-accent">{{ $house->unit_price }}</div></div>
            <div class="text-center p-3 bg-gray-50 rounded-lg"><div class="text-xs text-gray-500 mb-1">浏览</div><div class="font-medium">{{ $house->view_count ?? 0 }}</div></div>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-50"><div class="text-xs text-gray-500 mb-1">地址</div><div class="text-sm">{{ $house->city ?? '' }} {{ $house->district ?? '' }} {{ $house->address ?? '-' }}</div></div>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm">
        <h2 class="text-lg font-bold mb-4"><i class="fa fa-file-text-o text-primary mr-2"></i>房源描述</h2>
        <p class="text-sm leading-relaxed text-gray-600 whitespace-pre-line">{{ $house->description }}</p>
    </div>

    @if($house->latitude && $house->longitude)
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <h2 class="text-lg font-bold mb-4"><i class="fa fa-map-marker text-primary mr-2"></i>位置周边</h2>
        <div class="bg-gray-100 rounded-lg h-64 flex items-center justify-center text-gray-400">
            <div class="text-center"><i class="fa fa-map-o text-4xl mb-2"></i><p class="text-sm">地图加载中（集成高德/百度地图 API 后显示）</p><p class="text-xs mt-1">{{ $house->latitude }}, {{ $house->longitude }}</p></div>
        </div>
    </div>
    @endif

    @if($related->isNotEmpty())
    <div class="bg-white rounded-xl p-6 shadow-sm">
        <h2 class="text-lg font-bold mb-4"><i class="fa fa-th text-primary mr-2"></i>相关房源</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($related as $item)
            <a href="{{ route('houses.show', $item->id) }}" class="group">
                <img src="{{ $item->cover }}" class="w-full h-32 object-cover rounded-lg group-hover:opacity-80 transition">
                <h4 class="text-sm mt-2 truncate group-hover:text-primary">{{ $item->title }}</h4>
                <span class="text-accent font-bold text-sm">{{ $item->formatted_price }}</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

<div class="space-y-4">
    <div class="bg-gradient-to-br from-primary to-primary-dark text-white rounded-xl p-6 shadow-lg text-center">
        <div class="text-3xl font-bold">{{ $house->type === 'rent' ? number_format($house->rent_price) . ' 元/月' : $house->formatted_price }}</div>
        @if($house->type !== 'rent')<div class="text-sm text-white/80 mt-1">单价 {{ $house->unit_price }}</div>@endif
        <div class="mt-4">
            @if($house->status === 'sale')<span class="bg-green-500 text-white text-sm px-3 py-1 rounded-full">在售中</span>
            @elseif($house->status === 'sold')<span class="bg-gray-600 text-white text-sm px-3 py-1 rounded-full">已售</span>
            @elseif($house->status === 'rent')<span class="bg-blue-500 text-white text-sm px-3 py-1 rounded-full">出租中</span>@endif
        </div>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm">
        @if (auth()->check())
        @if(auth()->user()->favorites()->where('house_id', $house->id)->exists())
            <form action="{{ route('user.favorites.toggle', $house->id) }}" method="POST">{{ csrf_field() }}<button class="w-full bg-accent text-white py-3 rounded-xl font-medium hover:bg-orange-600 transition mb-3"><i class="fa fa-heart mr-1"></i> 已收藏</button></form>
        @else
            <form action="{{ route('user.favorites.toggle', $house->id) }}" method="POST">{{ csrf_field() }}<button class="w-full bg-gray-100 text-gray-700 py-3 rounded-xl font-medium hover:bg-gray-200 transition mb-3"><i class="fa fa-heart-o mr-1"></i> 收藏房源</button></form>
        @endif
        @else<a href="{{ route('login') }}" class="block w-full bg-gray-100 text-gray-700 py-3 rounded-xl font-medium hover:bg-gray-200 transition mb-3 text-center"><i class="fa fa-heart-o mr-1"></i> 登录后收藏</a>@endif

        @if($house->agent)
        <div class="flex items-center space-x-3 py-3 border-t border-gray-50">
            <img src="{{ $house->agent->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($house->agent->name) . '&size=48' }}" class="w-12 h-12 rounded-full">
            <div class="flex-1"><div class="font-medium">{{ $house->agent->name }}</div><div class="text-xs text-gray-500">{{ $house->agent->agency ?? '' }}</div><div class="text-xs text-accent">{{ $house->agent->formatted_rating }}</div></div>
        </div>
        @endif

        @if (auth()->check())
        <button onclick="document.getElementById('viewing-modal').classList.remove('hidden')" class="w-full bg-primary text-white py-3 rounded-xl font-medium hover:bg-primary-dark transition mt-3"><i class="fa fa-calendar mr-1"></i> 预约看房</button>
        @else<a href="{{ route('login') }}" class="block w-full bg-primary text-white py-3 rounded-xl font-medium hover:bg-primary-dark transition mt-3 text-center"><i class="fa fa-phone mr-1"></i> 登录后联系</a>@endif
    </div>
</div>
</div>

@if (auth()->check())
<div id="viewing-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <div class="flex items-center justify-between mb-4"><h3 class="text-lg font-bold">预约看房</h3><button onclick="document.getElementById('viewing-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="fa fa-times text-xl"></i></button></div>
        <form action="{{ route('user.viewings.store', $house->id) }}" method="POST">
            {{ csrf_field() }}
            <div class="space-y-3">
                <div><label class="text-sm text-gray-600">姓名</label><input type="text" name="name" required value="{{ Auth::user()->name }}" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm mt-1"></div>
                <div><label class="text-sm text-gray-600">手机</label><input type="text" name="phone" required value="{{ Auth::user()->phone ?? '' }}" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm mt-1"></div>
                <div><label class="text-sm text-gray-600">看房时间</label><input type="datetime-local" name="appointment_time" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm mt-1"></div>
                <div><label class="text-sm text-gray-600">备注</label><textarea name="remark" rows="2" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm mt-1" placeholder="可选"></textarea></div>
            </div>
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-medium hover:bg-primary-dark transition mt-4">提交预约</button>
        </form>
    </div>
</div>
@endif
@endsection
