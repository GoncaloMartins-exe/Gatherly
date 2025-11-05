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
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'invitation'; // 'invitation' em minúsculo

    /**
     * Desativa os timestamps 'created_at' e 'updated_at' automáticos do Laravel.
     * O teu schema tem 'sent_at' com um 'DEFAULT', que a BD tratará.
     */
    
    public $timestamps = true;
    const CREATED_AT = 'sent_at';
    const UPDATED_AT = null;

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'sender_id',
        'receiver_id',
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
            'sent_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o utilizador (sender) que enviou o convite.
     *
     * Define uma relação muitos-para-um:
     * um Invitation é enviado por um User.
     */
    public function sender(): BelongsTo
    {
        // A chave estrangeira 'sender_id' aponta para um User
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Obtém o utilizador (receiver) que recebeu o convite.
     *
     * Define uma relação muitos-para-um:
     * um Invitation é recebido por um User.
     */
    public function receiver(): BelongsTo
    {
        // A chave estrangeira 'receiver_id' aponta para um User
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Obtém o evento para o qual o convite foi feito.
     *
     * Define uma relação muitos-para-um:
     * um Invitation pertence a um Event.
     */
    public function event(): BelongsTo
    {
        // A chave estrangeira 'event_id' aponta para um Event
        return $this->belongsTo(Event::class, 'event_id');
    }
}