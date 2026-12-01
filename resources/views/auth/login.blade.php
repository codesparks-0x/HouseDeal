@extends('layouts.app')
@section('title', '登录 - ' . config('site.name'))
@section('content')
<div class="max-w-md mx-auto mt-8">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center mb-6"><i class="fa fa-user-circle text-5xl text-primary mb-2"></i><h2 class="text-xl font-bold">用户登录</h2></div>
        <form action="{{ route('login') }}" method="POST">{{ csrf_field() }}
            <div class="space-y-4">
                <div><label class="text-sm text-gray-600">邮箱</label><div class="relative mt-1"><i class="fa fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i><input type="email" name="email" required value="{{ old('email') }}" class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary" placeholder="请输入邮箱"></div></div>
                <div><label class="text-sm text-gray-600">密码</label><div class="relative mt-1"><i class="fa fa-key absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i><input type="password" name="password" required class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary" placeholder="请输入密码"></div></div>
                <div class="flex items-center justify-between"><label class="flex items-center text-sm text-gray-600"><input type="checkbox" name="remember" class="mr-2"> 记住我</label><a href="{{ route('password.request') }}" class="text-sm text-primary hover:underline">忘记密码？</a></div>
                <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-medium hover:bg-primary-dark transition"><i class="fa fa-sign-in mr-1"></i> 登录</button>
            </div>
        </form>
        <div class="text-center mt-6 pt-6 border-t border-gray-50"><span class="text-sm text-gray-500">还没有账号？</span><a href="{{ route('register') }}" class="text-sm text-primary hover:underline">立即注册</a></div>
    </div>
    @if(config('site.demo_account'))<div class="bg-blue-50 rounded-xl p-4 mt-4 text-xs text-gray-500 text-center">测试账号：{{ config('site.demo_account') }}</div>@endif
</div>
@endsection
