<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'transaction';

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null; 

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ticket_id',
        'payment_method', 
        'status',         
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o Ticket ao qual esta transação pertence.
     */
    public function ticket(): BelongsTo
    {
        // Este Model ('Transaction') tem a chave estrangeira 'ticket_id'
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }
}