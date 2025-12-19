<?php

namespace Database\Factories;

use App\Models\Vote;
use App\Models\User;
use App\Models\PollOption;
use Illuminate\Database\Eloquent\Factories\Factory;

class VoteFactory extends Factory
{
    protected $model = Vote::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'option_id' => PollOption::factory(),
            'voted_at' => now(),
        ];
    }
}