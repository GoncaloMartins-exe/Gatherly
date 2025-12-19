<?php

namespace Database\Factories;

use App\Models\GroupMessage;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GroupMessageFactory extends Factory
{
    protected $model = GroupMessage::class;

    public function definition(): array
    {
        return [
            'content' => $this->faker->realText(rand(10, 80)), 
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'created_at' => now(),
        ];
    }
}