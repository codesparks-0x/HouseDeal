<?php

namespace Database\Factories;

use App\Community;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Community>
 */
class CommunityFactory extends Factory
{
    protected $model = Community::class;

    public function definition(): array
    {
        return [
            'name'            => $this->faker->city().'花园',
            'city'            => '上海',
            'district'        => '浦东新区',
            'address'         => $this->faker->streetAddress(),
            'build_year'      => $this->faker->numberBetween(1998, 2024),
            'green_rate'      => $this->faker->randomFloat(2, 10, 45),
            'total_buildings' => $this->faker->numberBetween(1, 30),
            'total_houses'    => $this->faker->numberBetween(100, 3000),
            'avg_price'       => $this->faker->numberBetween(30000, 120000),
        ];
    }
}
