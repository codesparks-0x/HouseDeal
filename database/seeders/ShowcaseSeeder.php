<?php

namespace Database\Seeders;

use App\Showcase;
use Illuminate\Database\Seeder;

class ShowcaseSeeder extends Seeder
{
    /**
     * 开源案例广场种子数据（借鉴 GVA 案例广场思路：官方示例 + 社区案例）。
     */
    public function run()
    {
        $cases = [
            [
                'title'       => 'HouseDeal 官方演示站',
                'author'      => 'HouseDeal 团队',
                'industry'    => '房产',
                'description' => '官方标准部署演示：完整覆盖二手房、新房、租房业务流，内置经纪人体系与交易流程，开箱即用。',
                'highlights'  => ['标准业务流演示', '完整后台管理', '种子数据齐全'],
                'is_official' => true,
                'is_featured' => true,
                'sort'        => 100,
                'status'      => Showcase::STATUS_PUBLISHED,
            ],
            [
                'title'       => '城南不动产',
                'author'      => '某本地中介团队',
                'industry'    => '房产',
                'description' => '基于模板二次开发的本地中介站：接入自有房源库存，定制经纪人绩效报表与带看排期模块。',
                'highlights'  => ['自有房源接入', '经纪人绩效报表', '带看排期定制'],
                'is_official' => false,
                'is_featured' => true,
                'sort'        => 90,
                'status'      => Showcase::STATUS_PUBLISHED,
            ],
            [
                'title'       => '园区公寓租赁平台',
                'author'      => '某产业园区物业',
                'industry'    => '长租公寓',
                'description' => '聚焦公寓租赁场景改造：砍掉买卖业务线，强化租约管理、在线缴费与工单报修流程。',
                'highlights'  => ['租约管理', '在线缴费', '工单报修'],
                'is_official' => false,
                'is_featured' => false,
                'sort'        => 80,
                'status'      => Showcase::STATUS_PUBLISHED,
            ],
            [
                'title'       => '县域找房小程序前端站',
                'author'      => '社区贡献者',
                'industry'    => '房产',
                'description' => '面向县域下沉市场的轻量改造：首页精简、接口复用，配套微信小程序端复用同一套 API。',
                'highlights'  => ['API 复用小程序', '轻量化首页', '下沉市场适配'],
                'is_official' => false,
                'is_featured' => false,
                'sort'        => 70,
                'status'      => Showcase::STATUS_PUBLISHED,
            ],
        ];

        foreach ($cases as $case) {
            Showcase::updateOrCreate(['title' => $case['title']], $case);
        }
    }
}
