<?php

namespace Database\Factories;

use App\Agent;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agent>
 */
class AgentFactory extends Factory
{
    protected $model = Agent::class;

    public function definition(): array
    {
        return [
            'user_id'    => null,
            'name'       => $this->faker->name(),
            'phone'      => $this->faker->phoneNumber(),
            'email'      => $this->faker->unique()->safeEmail(),
            'agency'     => '链家',
            'license_no' => 'LIC-'.$this->faker->unique()->numerify('######'),
            'rating'     => $this->faker->randomFloat(1, 4, 5),
        ];
    }

    public function forUser(User $user): static
    {
        return $this->state(fn () => ['user_id' => $user->id]);
    }
}
