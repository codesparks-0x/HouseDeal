@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h1 class="text-xl font-bold text-gray-900 mb-2">重置密码</h1>
        <p class="text-sm text-gray-500 mb-6">请设置新的登录密码。</p>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="text-sm text-gray-600">邮箱</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required
                       class="mt-1 w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                       placeholder="请输入邮箱">
                @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm text-gray-600">新密码</label>
                <input type="password" name="password" required
                       class="mt-1 w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary"
                       placeholder="至少 6 位字符">
            </div>
            <div>
                <label class="text-sm text-gray-600">确认新密码</label>
                <input type="password" name="password_confirmation" required
                       class="mt-1 w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full py-3 bg-primary text-white rounded-xl text-sm font-medium hover:opacity-90">
                重置密码
            </button>
        </form>
    </div>
</div>
@endsection
