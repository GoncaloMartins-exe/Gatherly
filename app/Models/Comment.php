<?php

namespace App\Models;

// Importar classes de Model e Relações
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'comment'; // 'comment' em minúsculo

    /**
     * Desativa os timestamps 'created_at' e 'updated_at' automáticos do Laravel.
     * O teu schema tem 'created_at' com um 'DEFAULT', que a BD tratará.
     */
    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'content',
        'user_id',
        'event_id',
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
     * Obtém o utilizador (autor) a quem este comentário pertence.
     *
     * Define uma relação muitos-para-um:
     * um Comment pertence a exatamente um User.
     */
    public function user(): BelongsTo
    {
        // Este Model ('Comment') tem a chave estrangeira 'user_id'
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtém o evento a que este comentário pertence.
     *
     * Define uma relação muitos-para-um:
     * um Comment pertence a exatamente um Event.
     */
    public function event(): BelongsTo
    {
        // Este Model ('Comment') tem a chave estrangeira 'event_id'
        return $this->belongsTo(Event::class, 'event_id');
    }
}