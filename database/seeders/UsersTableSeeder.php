<?php

namespace Database\Seeders;

use App\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => '管理员',
            'email'    => 'admin@housedeal.com',
            'password' => bcrypt('admin123'),
            'phone'    => '13800000001',
            'role'     => User::ROLE_ADMIN,
            'avatar'   => '/img/demo/av1.jpg',
        ]);

        // Agent user
        User::create([
            'name'     => '张经纪',
            'email'    => 'agent@housedeal.com',
            'password' => bcrypt('agent123'),
            'phone'    => '13800000002',
            'role'     => User::ROLE_AGENT,
            'avatar'   => '/img/demo/av2.jpg',
        ]);

        // Regular users（替代旧 factory() 用法）
        $avatars = ['/img/demo/av3.jpg', '/img/demo/av4.jpg', '/img/demo/av5.jpg'];
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name'     => "测试用户{$i}",
                'email'    => "user{$i}@housedeal.com",
                'password' => bcrypt('user123'),
                'phone'    => '13800000'.str_pad($i + 2, 3, '0', STR_PAD_LEFT),
                'role'     => User::ROLE_USER,
                'avatar'   => $avatars[$i % 3],
            ]);
        }
    }
}
