<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'transaction'; // 'transaction' em minúsculo

    /**
     * O teu schema tem 'created_at' como o timestamp de criação.
     */
    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null; // Não temos 'updated_at'

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'ticket_id',
        'payment_method', // O teu ENUM
        'status',         // O teu ENUM
    ];

    /**
     * Converte atributos para tipos de dados específicos.
     *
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
     * Obtém o bilhete (Ticket) ao qual esta transação pertence.
     *
     * Define uma relação muitos-para-um:
     * uma Transaction pertence a um Ticket.
     */
    public function ticket(): BelongsTo
    {
        // Este Model ('Transaction') tem a chave estrangeira 'ticket_id'
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }
}