<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('now', '+6 months');
        $endDate = (clone $startDate)->modify('+' . rand(2, 48) . ' hours');

        // Gerar Título Realista
        $prefixes = ['Festival', 'Workshop', 'Conferência', 'Encontro', 'Torneio', 'Aula Aberta', 'Jantar', 'Exposição'];
        $topics = ['de Jazz', 'de Laravel', 'de Culinária', 'Solidário', 'de Gaming', 'de Fotografia', 'de Yoga', 'Tech'];
        
        $title = $this->faker->randomElement($prefixes) . ' ' . 
                 $this->faker->randomElement($topics) . ' ' . 
                 $this->faker->year();  

        return [
            'title' => $title,
            
            'description' => $this->faker->text(250), 
            
            'start_date' => $startDate,
            'end_date' => $endDate,
            'location' => $this->faker->city() . ', ' . $this->faker->country(),
            'visibility' => $this->faker->randomElement(['public', 'private']),
            'status' => 'scheduled',
            'capacity' => $this->faker->numberBetween(20, 500),
            'price' => $this->faker->randomFloat(2, 0, 100),
            'latitude' => $this->faker->latitude(36, 42),
            'longitude' => $this->faker->longitude(-9, -6),
            'requires_approval' => $this->faker->boolean(20),
            'creator_id' => User::factory(),
            'image_path' => null,
            'created_at' => $this->faker->dateTimeBetween('-1 year', '-1 month'),
        ];
    }

    // Estados para diversificar dados
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'cancelled']);
    }

    public function finished(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'finished', 
            'start_date' => '-1 week', 
            'end_date' => '-1 day'
        ]);
    }
}