<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Poll extends Model
{
    use HasFactory;

    protected $table = 'poll';

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'content',
        'is_open',
        'event_id',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'is_open' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(PollOption::class, 'poll_id');
    }

    /**
     * Obtém todos os votos desta Poll 
     * Isto permite fazer $poll->votes em vez de loops complexos.
     */
    public function votes(): HasManyThrough
    {
        return $this->hasManyThrough(
            Vote::class,       
            PollOption::class,  // O modelo intermédio
            'poll_id',          // Chave estrangeira no PollOption
            'option_id',        // Chave estrangeira no Vote
            'id',               // Chave local no Poll
            'id'                // Chave local no PollOption
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Métodos Auxiliares
    |--------------------------------------------------------------------------
    */

    /**
     * Verifica se um utilizador específico já votou nesta sondagem.
     */
    public function hasUserVoted(?User $user): bool
    {
        // Se não houver utilizador, não votou
        if (!$user) {
            return false;
        }
        return $this->votes()->where('user_id', $user->id)->exists();
    }
}