<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class Poll extends Model
{
    use HasFactory;

    protected $table = 'poll';
    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = ['content', 'is_open', 'event_id'];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'is_open' => 'boolean',
        ];
    }

    // --- RELATIONS ---
    public function event(): BelongsTo { return $this->belongsTo(Event::class, 'event_id'); }
    public function options(): HasMany { return $this->hasMany(PollOption::class, 'poll_id'); }
    
    public function votes(): HasManyThrough
    {
        return $this->hasManyThrough(Vote::class, PollOption::class, 'poll_id', 'option_id', 'id', 'id');
    }

    // --- HELPER METHODS ---
    public function hasUserVoted(?User $user): bool
    {
        if (!$user) return false;
        return $this->votes()->where('user_id', $user->id)->exists();
    }

    // --- BUSINESS LOGIC ---

    /**
     * Creates a Poll, its Options, and Notifies Attendees.
     */
    public static function createPoll(Event $event, string $content, array $options)
    {
        // 1. Create Poll
        $poll = self::create([
            'content' => $content,
            'event_id' => $event->id,
        ]);

        // 2. Create Options
        foreach ($options as $optionText) {
            PollOption::create([
                'poll_id' => $poll->id,
                'option_text' => $optionText,
            ]);
        }

        // 3. Notify Confirmed Attendees
        $attendees = $event->attendees()
            ->where('users.id', '!=', Auth::id())
            ->wherePivot('status', 'confirmed')
            ->get();

        foreach ($attendees as $attendee) {
            NotificationService::send(
                userId: $attendee->id,
                type: 'poll',
                message: "Nova sondagem no evento '{$event->title}': {$poll->content}",
                relatedEntityId: $poll->id,
                priority: 'medium'
            );
        }

        return $poll;
    }

    /**
     * Handles the voting logic. Returns array status.
     */
    public function castVote(User $user, $optionId)
    {
        // Validation 1: Event Status
        if ($this->event->status === 'cancelled') {
            return ['status' => 'error', 'msg' => 'Não é possível votar num evento cancelado.'];
        }

        // Validation 2: Is Confirmed Attendee
        $isConfirmed = $this->event->attendees()
            ->where('user_id', $user->id)
            ->wherePivot('status', 'confirmed')
            ->exists();

        if (!$isConfirmed) {
            return ['status' => 'error', 'msg' => 'Apenas participantes confirmados podem votar.'];
        }

        // Validation 3: Already Voted
        if ($this->hasUserVoted($user)) {
            return ['status' => 'error', 'msg' => 'Já votaste nesta votação.'];
        }

        // Validation 4: Option belongs to this poll
        $option = $this->options()->find($optionId);
        if (!$option) {
            return ['status' => 'error', 'msg' => 'Opção inválida.'];
        }

        // Create Vote
        Vote::create([
            'user_id' => $user->id,
            'option_id' => $option->id,
        ]);

        return ['status' => 'success', 'msg' => 'Voto registado com sucesso!'];
    }
}