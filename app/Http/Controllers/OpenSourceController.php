<?php

namespace App\Http\Controllers;

use App\Showcase;

/**
 * 开源生态（借鉴 GVA 思路）：
 * - info()     开源信息页：项目介绍、技术栈、功能特性、开源协议、参与贡献
 * - showcase() 案例广场：展示基于本模板部署/改造的真实案例
 * 配合页脚「开源驱动」标识，形成完整开源生态闭环。
 */
class OpenSourceController extends Controller
{
    /**
     * 开源信息页。
     */
    public function info()
    {
        $site   = config('site');
        $github = $site['github'];

        return view('opensource.info', compact('site', 'github'));
    }

    /**
     * 开源案例广场。
     */
    public function showcase()
    {
        $featured = Showcase::featured()->get();
        $cases    = Showcase::published()
            ->orderByDesc('sort')
            ->orderByDesc('created_at')
            ->get();
        $github = config('site.github');

        return view('opensource.showcase', compact('featured', 'cases', 'github'));
    }
}
