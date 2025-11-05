<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne; 

class Ticket extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'ticket'; 

    public $timestamps = true;
    const CREATED_AT = 'purchase_date';
    const UPDATED_AT = null;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'event_id',
        'status', 
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'purchase_date' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o utilizador a quem este bilhete pertence.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtém o evento ao qual este bilhete pertence.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Obtém a Transaction associada a este bilhete.
     */
    public function transaction(): HasOne
    {
        // O Model 'Transaction' tem a chave estrangeira 'ticket_id'
        return $this->hasOne(Transaction::class, 'ticket_id');
    }
}