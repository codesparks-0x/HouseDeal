@extends('layouts.app')

@section('title', '开源信息 - ' . config('site.name'))

@section('content')
<div class="bg-gradient-to-br from-primary to-primary-dark rounded-2xl text-white p-8 md:p-12 mb-8 relative overflow-hidden">
    <div class="absolute -right-8 -top-8 opacity-10"><i class="fa fa-github text-[160px]"></i></div>
    <div class="relative">
        <span class="inline-flex items-center bg-white/15 backdrop-blur px-3 py-1 rounded-full text-xs mb-4"><i class="fa fa-code-fork mr-1.5"></i>Open Source · MIT License</span>
        <h1 class="text-3xl md:text-4xl font-bold mb-3">{{ $site['name'] }} 是一个开源项目</h1>
        <p class="text-white/85 text-sm md:text-base max-w-2xl leading-relaxed">{{ $site['slogan'] }}。整套系统采用 MIT 协议开源，可自由用于商业部署与二次开发——这正是 {{ $site['name'] }} 生态持续生长的根基。</p>
        <div class="flex flex-wrap gap-3 mt-6">
            @if($github)
            <a href="{{ $github }}" target="_blank" rel="noopener" class="bg-white text-primary font-medium px-5 py-2.5 rounded-lg text-sm hover:bg-primary-light transition"><i class="fa fa-github mr-1.5"></i>GitHub 仓库</a>
            <a href="{{ $github }}/issues/new" target="_blank" rel="noopener" class="bg-white/15 backdrop-blur border border-white/30 text-white px-5 py-2.5 rounded-lg text-sm hover:bg-white/25 transition"><i class="fa fa-bug mr-1.5"></i>提交 Issue</a>
            @endif
            <a href="{{ route('opensource.showcase') }}" class="bg-accent text-white px-5 py-2.5 rounded-lg text-sm hover:bg-orange-600 transition font-medium"><i class="fa fa-th-large mr-1.5"></i>开源案例广场</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold mb-4"><i class="fa fa-info-circle text-primary mr-2"></i>项目介绍</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ $site['name'] }} 是一套基于 Laravel 构建的开源房产交易网站模板，包含完整的前后台界面、用户权限体系、经纪人管理、看房预约与交易流程，开箱即用、换品牌只需改配置。</p>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach([['fa-cubes', '业务模块', '房源/小区/交易/预约'], ['fa-shield', '权限体系', '用户+经纪人+管理员'], ['fa-magic', '品牌模板', '一处配置全站换肤'], ['fa-database', '种子数据', 'seed 即可演示']] as $item)
                <div class="bg-gray-bg rounded-lg p-3">
                    <div class="text-primary mb-1"><i class="fa {{ $item[0] }}"></i></div>
                    <div class="text-sm font-medium">{{ $item[1] }}</div>
                    <div class="text-xs text-gray-500 mt-0.5">{{ $item[2] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold mb-4"><i class="fa fa-layer-group text-primary mr-2"></i>技术栈</h2>
            <div class="flex flex-wrap gap-2">
                @foreach(['Laravel', 'MySQL', 'Blade 模板', 'Tailwind CSS', 'Vue 3', 'Font Awesome', 'Webpack Mix'] as $tech)
                <span class="bg-primary-light text-primary text-xs font-medium px-3 py-1.5 rounded-full">{{ $tech }}</span>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold mb-4"><i class="fa fa-rocket text-primary mr-2"></i>快速开始</h2>
            <pre class="bg-gray-900 text-gray-100 text-xs rounded-lg p-4 overflow-x-auto leading-relaxed"><code>git clone {{ $github ?: '<your-repo>' }} && cd housedeal
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan serve</code></pre>
            <p class="text-xs text-gray-500 mt-3"><i class="fa fa-lightbulb-o text-accent mr-1"></i>种子数据内置演示房源与管理员账号（{{ config('site.demo_account') }}），启动后即可完整体验。</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold mb-4"><i class="fa fa-users text-primary mr-2"></i>参与贡献</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                <div class="border border-gray-100 rounded-lg p-4">
                    <div class="font-medium mb-1"><i class="fa fa-bug text-accent mr-1.5"></i>报缺陷</div>
                    <p class="text-xs text-gray-500 leading-relaxed">发现 Bug 请在 GitHub 提交 Issue，附复现步骤与环境信息。</p>
                </div>
                <div class="border border-gray-100 rounded-lg p-4">
                    <div class="font-medium mb-1"><i class="fa fa-code text-primary mr-1.5"></i>提代码</div>
                    <p class="text-xs text-gray-500 leading-relaxed">Fork 仓库、新建分支提交 PR，通过 CI 与 Code Review 后合入。</p>
                </div>
                <div class="border border-gray-100 rounded-lg p-4">
                    <div class="font-medium mb-1"><i class="fa fa-th-large text-green-500 mr-1.5"></i>晒案例</div>
                    <p class="text-xs text-gray-500 leading-relaxed">用本模板部署了站点？欢迎到<a href="{{ route('opensource.showcase') }}" class="text-primary hover:underline">案例广场</a>展示你的作品。</p>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-bold mb-3"><i class="fa fa-file-text-o text-primary mr-2"></i>开源协议</h3>
            <span class="inline-block bg-green-50 text-green-600 text-xs font-medium px-3 py-1.5 rounded-full mb-3">MIT License</span>
            <p class="text-xs text-gray-500 leading-relaxed">允许免费商用、修改与分发，仅需保留版权声明。二次开发改造后的站点，建议回到<a href="{{ route('opensource.showcase') }}" class="text-primary hover:underline">案例广场</a>回馈社区。</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-bold mb-3"><i class="fa fa-link text-primary mr-2"></i>相关链接</h3>
            <ul class="space-y-2.5 text-sm">
                @if($github)
                <li><a href="{{ $github }}" target="_blank" rel="noopener" class="text-gray-600 hover:text-primary flex items-center"><i class="fa fa-github w-5"></i>GitHub 仓库</a></li>
                <li><a href="{{ $github }}/issues" target="_blank" rel="noopener" class="text-gray-600 hover:text-primary flex items-center"><i class="fa fa-question-circle-o w-5"></i>问题反馈</a></li>
                <li><a href="{{ $github }}/pulls" target="_blank" rel="noopener" class="text-gray-600 hover:text-primary flex items-center"><i class="fa fa-code-fork w-5"></i>贡献代码 (PR)</a></li>
                @endif
                <li><a href="{{ route('opensource.showcase') }}" class="text-gray-600 hover:text-primary flex items-center"><i class="fa fa-th-large w-5"></i>开源案例广场</a></li>
            </ul>
        </div>

        <div class="bg-gradient-to-br from-accent to-orange-500 rounded-xl text-white p-6">
            <h3 class="font-bold mb-2"><i class="fa fa-arrows-h mr-2"></i>开源生态闭环</h3>
            <p class="text-xs text-white/90 leading-relaxed">官方开源 → 社区部署 → 案例回馈 → 吸引更多贡献者，每一环都在为 {{ $site['name'] }} 注入新活力。</p>
        </div>
    </div>
</div>
@endsection
