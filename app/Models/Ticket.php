<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne; // Importar HasOne

class Ticket extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'ticket'; // 'ticket' em minúsculo

    /**
     * O teu schema tem 'purchase_date' como o timestamp de criação.
     */
    public $timestamps = true;
    const CREATED_AT = 'purchase_date';
    const UPDATED_AT = null; // Não temos 'updated_at'

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'event_id',
        'status', // O teu ENUM
    ];

    /**
     * Converte atributos para tipos de dados específicos.
     *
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
     * Obtém o utilizador (comprador) a quem este bilhete pertence.
     *
     * Define uma relação muitos-para-um:
     * um Ticket pertence a um User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtém o evento ao qual este bilhete pertence.
     *
     * Define uma relação muitos-para-um:
     * um Ticket pertence a um Event.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Obtém a transação (Transaction) associada a este bilhete.
     *
     * Define uma relação um-para-um:
     * um Ticket tem exatamente uma Transaction.
     */
    public function transaction(): HasOne
    {
        // O Model 'Transaction' tem a chave estrangeira 'ticket_id'
        return $this->hasOne(Transaction::class, 'ticket_id');
    }
}