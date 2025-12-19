<?php

namespace Database\Factories;

use App\Models\UpdateNotification;
use App\Models\Notification;
use App\Models\Event;
use App\Models\Poll;
use App\Models\Comment;
use App\Models\Invitation;
use Illuminate\Database\Eloquent\Factories\Factory;

class UpdateNotificationFactory extends Factory
{
    protected $model = UpdateNotification::class;

    public function definition(): array
    {
        return [
            'notification_id' => Notification::factory(), 
            'type' => 'event_edited', 
            'message' => $this->faker->sentence(),
            'event_id' => Event::factory(), 
            'poll_id' => null,
            'comment_id' => null,
            'invitation_id' => null,
        ];
    }

    // --- ESTADOS PARA OS VÁRIOS TIPOS ---

    // 1. Caso seja sobre Polls
    public function poll(Poll $poll = null): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'poll',
            'poll_id' => $poll?->id ?? Poll::factory(), 
            'event_id' => null,
            'comment_id' => null,
            'invitation_id' => null,
            'message' => 'Nova votação disponível!',
        ]);
    }

    // 2. Caso seja sobre Comentários
    public function comment(Comment $comment = null): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'comment',
            'comment_id' => $comment?->id ?? Comment::factory(),
            'event_id' => null, 
            'poll_id' => null,
            'invitation_id' => null,
            'message' => 'Alguém comentou no teu evento.',
        ]);
    }

    // 3. Caso seja sobre Convites
    public function invitation(Invitation $invite = null): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'invitation',
            'invitation_id' => $invite?->id ?? Invitation::factory(),
            'event_id' => null,
            'poll_id' => null,
            'comment_id' => null,
            'message' => 'Recebeste um novo convite.',
        ]);
    }

    // 4. Caso seja um tipo específico de evento 
    public function eventType(string $type, Event $event = null): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => $type,
            'event_id' => $event?->id ?? Event::factory(),
            'poll_id' => null,
            'comment_id' => null,
            'invitation_id' => null,
        ]);
    }
}