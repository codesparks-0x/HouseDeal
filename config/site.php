<?php

/*
|--------------------------------------------------------------------------
| 站点品牌配置（通用模板核心）
|--------------------------------------------------------------------------
| 改造为通用房产网站模板：所有品牌信息集中在此，视图统一通过
| view share 注入的 $site 或 config('site.*') 读取。
| 换品牌只需修改 .env 或本文件，无需改动任何视图代码。
*/

return [
    // 站点名称（如：XX房产网）
    'name'    => env('SITE_NAME', 'HouseDeal'),

    // 顶部公告栏标语
    'slogan'  => env('SITE_SLOGAN', '开箱即用的房产交易网站模板'),

    // 默认 SEO 标题后缀
    'title'   => env('SITE_TITLE', '专业房产交易平台'),

    // 项目仓库地址（页脚展示，通用部署可置空）
    'github'  => env('SITE_GITHUB', 'https://github.com/codesparks-0x/HouseDeal'),

    // ICP 备案号（部署到国内服务器时填写）
    'beian'   => env('SITE_BEIAN', ''),

    // 演示/测试账号提示（登录页展示；正式部署置空即可隐藏）
    'demo_account' => env('SITE_DEMO_ACCOUNT', 'admin@housedeal.com / admin123'),
];
