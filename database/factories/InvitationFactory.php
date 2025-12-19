<?php

namespace Database\Factories;

use App\Models\Invitation;
use App\Models\User;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvitationFactory extends Factory
{
    protected $model = Invitation::class;

    public function definition(): array
    {
        return [
            'sender_id' => User::factory(),
            'receiver_id' => User::factory(),
            'event_id' => Event::factory(),
            'status' => $this->faker->randomElement(['pending', 'accepted', 'rejected']),
            'sent_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}