<?php

namespace App\Models;

// Importar classes de Model e Relações
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importar HasMany

class Poll extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'poll'; // 'poll' em minúsculo

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'content',
        'is_open',
        'event_id',
    ];

    /**
     * @return array<string, string>
     */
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

    /**
     * Obtém o evento ao qual esta poll pertence.
     */
    public function event(): BelongsTo
    {
        // Este Model ('Poll') tem a chave estrangeira 'event_id'
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Obtém todas as PollOptions desta poll.
     */
    public function options(): HasMany
    {
        // O Model 'PollOption' tem a chave estrangeira 'poll_id'
        return $this->hasMany(PollOption::class, 'poll_id');
    }
}