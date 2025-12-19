<?php

namespace Database\Factories;

use App\Models\EventMessage;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventMessageFactory extends Factory
{
    protected $model = EventMessage::class;

    public function definition(): array
    {
        return [
            'subject' => $this->faker->randomElement([
                'Informação Importante', 'Alteração de Horário', 'Dica de Estacionamento',
                'Tragam os vossos portáteis', 'Onde nos encontrar', 'Agradecimento'
            ]),
            'content' => $this->faker->realText(rand(100, 300)),
            'event_id' => Event::factory(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}