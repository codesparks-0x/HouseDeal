<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $site['name'] . ' - ' . $site['title'])</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0066ff',
                        'primary-dark': '#0052cc',
                        'primary-light': '#e6f0ff',
                        accent: '#ff6600',
                        'gray-bg': '#f5f7fa',
                    },
                    fontFamily: {
                        sans: ['PingFang SC', 'Microsoft YaHei', 'Helvetica Neue', 'Arial', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
    @stack('styles')
</head>
<body class="bg-gray-bg text-gray-800 font-sans antialiased">

<div id="app">
<div class="bg-primary-dark text-white text-xs py-1.5 px-4 text-center">{{ $site['name'] }} - {{ $site['slogan'] }}</div>

<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-primary flex items-center"><i class="fa fa-home mr-1.5"></i>{{ $site['name'] }}</a>
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-primary-light text-primary' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">首页</a>
                    <a href="{{ route('houses.index', ['type' => 'second']) }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request('type') == 'second' ? 'bg-primary-light text-primary' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">二手房</a>
                    <a href="{{ route('houses.index', ['type' => 'new']) }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request('type') == 'new' ? 'bg-primary-light text-primary' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">新房</a>
                    <a href="{{ route('houses.index', ['type' => 'rent']) }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request('type') == 'rent' ? 'bg-primary-light text-primary' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">租房</a>
                    <a href="{{ route('communities.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('communities.*') ? 'bg-primary-light text-primary' : 'text-gray-600 hover:text-primary hover:bg-gray-50' }}">小区找房</a>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                @if (auth()->guest())
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-primary">登录</a>
                    <a href="{{ route('register') }}" class="text-sm bg-primary text-white px-4 py-2 rounded-lg hover:bg-primary-dark transition">注册</a>
                @else
                    <a href="{{ route('user.messages') }}" class="relative text-gray-500 hover:text-primary p-2 rounded-lg hover:bg-gray-50">
                        <i class="fa fa-bell"></i>
                        @if(Auth::user()->unreadMessagesCount() > 0)<span class="absolute top-0 right-0 bg-accent text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">{{ Auth::user()->unreadMessagesCount() }}</span>@endif
                    </a>
                    <div class="relative group">
                        <button class="flex items-center space-x-2 px-2 py-1.5 rounded-lg hover:bg-gray-50">
                            <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&size=32' }}" class="w-8 h-8 rounded-full" alt="avatar">
                            <span class="text-sm font-medium hidden sm:block">{{ Auth::user()->name }}</span>
                            <i class="fa fa-angle-down text-gray-400 text-sm"></i>
                        </button>
                        <div class="absolute right-0 top-full mt-1 w-48 bg-white rounded-xl shadow-lg border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                            <div class="py-1.5">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <div class="text-sm font-medium">{{ Auth::user()->name }}</div>
                                    <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
                                </div>
                                <a href="{{ route('user.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fa fa-tachometer w-4"></i> 个人中心</a>
                                <a href="{{ route('user.houses') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fa fa-th-list w-4"></i> 我的房源</a>
                                <a href="{{ route('user.favorites') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fa fa-heart w-4"></i> 我的收藏</a>
                                <a href="{{ route('user.viewings') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fa fa-calendar w-4"></i> 看房预约</a>
                                <a href="{{ route('user.messages') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fa fa-envelope w-4"></i> 消息中心</a>
                                @if(Auth::user()->isAdmin())
                                    <div class="border-t border-gray-100"></div>
                                    <a href="{{ route('admin.index') }}" class="block px-4 py-2 text-sm text-primary font-medium hover:bg-primary-light"><i class="fa fa-cog w-4"></i> 后台管理</a>
                                @endif
                                <div class="border-t border-gray-100"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    {{ csrf_field() }}
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"><i class="fa fa-sign-out w-4"></i> 退出登录</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</nav>

<div class="bg-gradient-to-r from-primary to-primary-dark text-white py-6">
    <div class="max-w-5xl mx-auto px-4">
        <form action="{{ route('houses.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="keyword" value="{{ request('keyword') }}" class="w-full pl-11 pr-4 py-3 rounded-xl text-gray-800 text-sm bg-white shadow-lg focus:outline-none focus:ring-2 focus:ring-accent" placeholder="搜索区域、小区、户型、关键词...">
            </div>
            <select name="type" class="px-4 py-3 rounded-xl text-gray-800 text-sm bg-white shadow-lg focus:outline-none sm:w-32">
                <option value="">全部类型</option>
                <option value="new" {{ request('type') == 'new' ? 'selected' : '' }}>新房</option>
                <option value="second" {{ request('type') == 'second' ? 'selected' : '' }}>二手房</option>
                <option value="rent" {{ request('type') == 'rent' ? 'selected' : '' }}>租房</option>
            </select>
            <button type="submit" class="bg-accent hover:bg-orange-600 text-white px-8 py-3 rounded-xl font-medium shadow-lg transition sm:w-32"><i class="fa fa-search mr-1"></i> 搜索</button>
        </form>
        <div class="flex items-center gap-2 mt-3 text-xs text-white/80">
            <span>热门搜索：</span>
            @foreach(['南山区', '学区房', '地铁房', '精装三房', '刚需'] as $tag)
                <a href="{{ route('houses.index', ['keyword' => $tag]) }}" class="hover:text-white hover:underline">{{ $tag }}</a>
                <span class="text-white/40">|</span>
            @endforeach
        </div>
    </div>
</div>

@if(session('success'))
<div class="max-w-7xl mx-auto px-4 mt-4"><div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center"><i class="fa fa-check-circle mr-2"></i> {{ session('success') }}</div></div>
@endif
@if(session('error'))
<div class="max-w-7xl mx-auto px-4 mt-4"><div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center"><i class="fa fa-exclamation-circle mr-2"></i> {{ session('error') }}</div></div>
@endif

<main class="max-w-7xl mx-auto px-4 py-8">@yield('content')</main>

<footer class="bg-gray-900 text-gray-400 mt-12">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="col-span-2">
                <h3 class="text-white text-xl font-bold mb-3"><i class="fa fa-home mr-1"></i>{{ $site['name'] }}</h3>
                <p class="text-sm leading-relaxed">{{ $site['slogan'] }}，支持二手房、新房、租房交易管理。基于 Laravel 构建，包含完整前后端界面、用户权限体系、经纪人管理、交易流程。</p>
                @if($site['github'])
                <!-- 页脚开源标识（GVA 生态思路：指向开源信息页，形成开源生态闭环） -->
                <a href="{{ route('opensource.info') }}" class="inline-flex items-center gap-2 mt-4 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg px-3 py-2 transition group">
                    <i class="fa fa-github text-white text-base group-hover:text-primary transition"></i>
                    <span class="text-xs leading-tight">
                        <span class="block text-gray-400">本站由 <span class="text-white font-medium">{{ $site['name'] }}</span> 开源驱动</span>
                        <span class="block text-gray-500 text-[10px]">MIT License · 点击了解开源生态</span>
                    </span>
                </a>
                @endif
                <p class="text-xs mt-3">MIT License &copy; {{ date('Y') }} {{ $site['name'] }}@if($site['github']) · <a href="{{ $site['github'] }}" class="text-primary hover:underline">GitHub</a>@endif
                @if($site['beian']) · <a href="https://beian.miit.gov.cn" class="hover:text-white" target="_blank" rel="noopener">{{ $site['beian'] }}</a>@endif</p>
            </div>
            <div>
                <h4 class="text-white font-medium mb-3">房源</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('houses.index', ['type' => 'second']) }}" class="hover:text-white">二手房</a></li>
                    <li><a href="{{ route('houses.index', ['type' => 'new']) }}" class="hover:text-white">新房</a></li>
                    <li><a href="{{ route('houses.index', ['type' => 'rent']) }}" class="hover:text-white">租房</a></li>
                    <li><a href="{{ route('communities.index') }}" class="hover:text-white">小区找房</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-medium mb-3">关于</h4>
                <ul class="space-y-2 text-sm">
                    @if($site['github'])
                    <li><a href="{{ $site['github'] }}" class="hover:text-white">GitHub 项目</a></li>
                    <li><a href="{{ $site['github'] }}/issues" class="hover:text-white">问题反馈</a></li>
                    @endif
                    <li><a href="{{ route('opensource.info') }}" class="hover:text-white">开源信息页</a></li>
                    <li><a href="{{ route('opensource.showcase') }}" class="hover:text-white">开源案例广场</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
</div>

<script>window.site = { name: '{{ config('site.name') }}', csrfToken: '{{ csrf_token() }}' };</script>
@stack('scripts')
</body>
</html>
