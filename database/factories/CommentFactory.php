<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\User;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'content' => $this->faker->realText(rand(30, 200)),
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'user_id' => User::factory(),
            'event_id' => Event::factory(),
        ];
    }
}