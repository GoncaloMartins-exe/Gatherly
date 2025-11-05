<?php

namespace App\Models;

// Importar classes de Model e Relações
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invitation extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'invitation';

    public $timestamps = true;
    const CREATED_AT = 'sent_at';
    const UPDATED_AT = null;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'event_id',
        'status', 
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o utilizador que enviou o convite
     */
    public function sender(): BelongsTo
    {
        // A chave estrangeira 'sender_id' aponta para um User
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Obtém o utilizador que recebeu o convite.
     */
    public function receiver(): BelongsTo
    {
        // A chave estrangeira 'receiver_id' aponta para um User
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Obtém o evento para o qual o convite foi feito.
     */
    public function event(): BelongsTo
    {
        // A chave estrangeira 'event_id' aponta para um Event
        return $this->belongsTo(Event::class, 'event_id');
    }
}