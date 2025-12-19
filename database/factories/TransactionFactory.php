<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::factory(),
            'payment_method' => $this->faker->randomElement(['credit_card', 'paypal', 'mbway']),
            'status' => 'completed',
            'created_at' => now(),
        ];
    }
}