@extends('layouts.app')
@section('title', '注册 - ' . config('site.name'))
@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <div class="text-center mb-6"><i class="fa fa-user-plus text-5xl text-green-500 mb-2"></i><h2 class="text-xl font-bold">用户注册</h2></div>
        <form action="{{ route('register') }}" method="POST">{{ csrf_field() }}
            <div class="space-y-4">
                <div><label class="text-sm text-gray-600">用户名</label><input type="text" name="name" required value="{{ old('name') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm mt-1 focus:outline-none focus:ring-2 focus:ring-primary" placeholder="请输入用户名"></div>
                <div><label class="text-sm text-gray-600">邮箱</label><input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm mt-1 focus:outline-none focus:ring-2 focus:ring-primary" placeholder="请输入邮箱"></div>
                <div><label class="text-sm text-gray-600">手机号（选填）</label><input type="text" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm mt-1 focus:outline-none focus:ring-2 focus:ring-primary" placeholder="请输入手机号"></div>
                <div><label class="text-sm text-gray-600">密码</label><input type="password" name="password" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm mt-1 focus:outline-none focus:ring-2 focus:ring-primary" placeholder="至少6位"></div>
                <div><label class="text-sm text-gray-600">确认密码</label><input type="password" name="password_confirmation" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm mt-1 focus:outline-none focus:ring-2 focus:ring-primary" placeholder="再次输入密码"></div>
                <button type="submit" class="w-full bg-green-500 text-white py-3 rounded-xl font-medium hover:bg-green-600 transition"><i class="fa fa-user-plus mr-1"></i> 注册</button>
            </div>
        </form>
        <div class="text-center mt-6 pt-6 border-t border-gray-50"><span class="text-sm text-gray-500">已有账号？</span><a href="{{ route('login') }}" class="text-sm text-primary hover:underline">立即登录</a></div>
    </div>
</div>
@endsection
