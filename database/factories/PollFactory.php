<?php

namespace Database\Factories;

use App\Models\Poll;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class PollFactory extends Factory
{
    protected $model = Poll::class;

    public function definition(): array
    {
        return [
            'content' => $this->faker->randomElement([
                'Qual o melhor dia para o próximo encontro?',
                'O que acharam do local?',
                'Devemos incluir almoço no preço?',
                'Qual o tópico preferido para o workshop?',
                'Como avaliam a organização?'
            ]),
            'is_open' => $this->faker->boolean(80), 
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'event_id' => Event::factory(),
        ];
    }
}