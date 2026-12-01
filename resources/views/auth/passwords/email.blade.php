@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h1 class="text-xl font-bold text-gray-900 mb-2">找回密码</h1>
        <p class="text-sm text-gray-500 mb-6">输入注册邮箱，我们将发送密码重置链接给您。</p>

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label class="text-sm text-gray-600">邮箱</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="mt-1 w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                       placeholder="请输入邮箱">
                @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full py-3 bg-primary text-white rounded-xl text-sm font-medium hover:opacity-90">
                发送重置链接
            </button>
        </form>

        <p class="mt-6 text-sm text-gray-500 text-center">
            想起密码了？<a href="{{ route('login') }}" class="text-primary hover:underline">返回登录</a>
        </p>
    </div>
</div>
@endsection
