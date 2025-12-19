<?php

namespace Database\Factories;

use App\Models\PollOption;
use App\Models\Poll;
use Illuminate\Database\Eloquent\Factories\Factory;

class PollOptionFactory extends Factory
{
    protected $model = PollOption::class;

    public function definition(): array
    {
        return [
            'poll_id' => Poll::factory(),
            'option_text' => ucfirst($this->faker->words(rand(1, 4), true)), 
        ];
    }
}