<?php

namespace Database\Factories;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(), 
            'is_read' => $this->faker->boolean(20), 
            'priority' => $this->faker->randomElement(['low', 'medium', 'high']),
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}