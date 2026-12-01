<?php

namespace Database\Factories;

use App\House;
use App\User;
use App\Viewing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Viewing>
 */
class ViewingFactory extends Factory
{
    protected $model = Viewing::class;

    public function definition(): array
    {
        return [
            'house_id'         => HouseFactory::new(),
            'user_id'          => UserFactory::new(),
            'appointment_time' => now()->addDay(),
            'status'           => Viewing::STATUS_PENDING,
            'name'             => $this->faker->name(),
            'phone'            => $this->faker->phoneNumber(),
            'remark'           => null,
        ];
    }
}
