<?php

namespace Database\Factories;

use App\Message;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        return [
            'user_id'      => UserFactory::new(),
            'from_user_id' => null,
            'type'         => Message::TYPE_SYSTEM,
            'title'        => $this->faker->sentence(),
            'content'      => $this->faker->paragraph(),
            'is_read'      => false,
        ];
    }
}
