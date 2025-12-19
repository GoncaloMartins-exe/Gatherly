<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\User;
use App\Models\Event;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        // Reportar um Evento
        return [
            'event_id' => Event::factory(),
            'comment_id' => null,
            'reporter_user_id' => User::factory(),
            'reason' => $this->faker->randomElement(['spam', 'fraud', 'inappropriate', 'misleading', 'other']),
            'details' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['pending', 'action_taken', 'rejected']),
            'created_at' => now(),
        ];
    }

    // Estado: Reportar Comentário
    public function forComment(Comment $comment = null): static
    {
        return $this->state(fn (array $attributes) => [
            'comment_id' => $comment?->id ?? Comment::factory(),
             'event_id' => $comment ? $comment->event_id : Event::factory(), 
        ]);
    }
}