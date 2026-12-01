<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Community;

class CommunitiesTableSeeder extends Seeder
{
    public function run()
    {
        $communities = [
            ['name' => '阳光花园', 'city' => '深圳市', 'district' => '南山区', 'address' => '南山区阳光花园小区', 'latitude' => 22.5333, 'longitude' => 113.9302, 'build_year' => 2015, 'developer' => '深圳阳光地产', 'property_company' => '阳光物业', 'green_rate' => 35.0, 'parking_ratio' => '1:1.2', 'total_buildings' => 18, 'total_houses' => 1200, 'description' => '阳光花园是南山区知名成熟社区，绿化率高，配套齐全。', 'avg_price' => 85000],
            ['name' => '翠湖豪苑', 'city' => '深圳市', 'district' => '福田区', 'address' => '福田区翠湖豪苑', 'latitude' => 22.5417, 'longitude' => 114.0587, 'build_year' => 2018, 'developer' => '福田地产', 'property_company' => '翠湖物业', 'green_rate' => 40.0, 'parking_ratio' => '1:1.5', 'total_buildings' => 12, 'total_houses' => 800, 'description' => '翠湖豪苑一线湖景大平层，豪华装修。', 'avg_price' => 120000],
            ['name' => '城市绿洲', 'city' => '深圳市', 'district' => '宝安区', 'address' => '宝安区城市绿洲', 'latitude' => 22.5530, 'longitude' => 113.9100, 'build_year' => 2016, 'developer' => '宝安建设', 'property_company' => '绿洲物业', 'green_rate' => 38.0, 'parking_ratio' => '1:1.0', 'total_buildings' => 15, 'total_houses' => 900, 'description' => '城市绿洲温馨社区，适合年轻白领和小家庭。', 'avg_price' => 65000],
        ];
        foreach ($communities as $data) Community::create($data);
    }
}
