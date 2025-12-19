<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\User;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'event_id' => Event::factory(),
            'status' => $this->faker->randomElement(['valid', 'used', 'expired', 'cancelled']),
            'purchase_date' => $this->faker->dateTimeBetween('-2 months', 'now'),
        ];
    }

    // Estados Úteis
    public function valid(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'valid']);
    }

    public function used(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'used']);
    }
}