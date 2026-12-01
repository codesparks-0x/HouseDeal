<?php

namespace Database\Factories;

use App\House;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<House>
 */
class HouseFactory extends Factory
{
    protected $model = House::class;

    public function definition(): array
    {
        return [
            'user_id'      => UserFactory::new(),
            'title'        => $this->faker->city().' '.$this->faker->numberBetween(1, 3).'室'.$this->faker->numberBetween(1, 2).'厅 精装修',
            'description'  => $this->faker->sentence(),
            'price'        => $this->faker->numberBetween(80, 800) * 10000,
            'rent_price'   => 0,
            'type'         => House::TYPE_SECOND,
            'status'       => House::STATUS_SALE,
            'city'         => '上海',
            'district'     => '浦东新区',
            'address'      => $this->faker->streetAddress(),
            'area'         => $this->faker->numberBetween(50, 200),
            'bedrooms'     => 2,
            'living_rooms' => 1,
            'bathrooms'    => 1,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }

    public function forRent(): static
    {
        return $this->state(fn () => [
            'type'       => House::TYPE_RENT,
            'status'     => House::STATUS_RENT,
            'price'      => 0,
            'rent_price' => $this->faker->numberBetween(2000, 12000),
        ]);
    }
}
