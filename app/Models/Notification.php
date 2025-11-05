<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne; // Importar HasOne

class Notification extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'notification'; // 'notification' em minúsculo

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
        'user_id',
        'is_read',
        'priority', // O teu ENUM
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
            'is_read' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o utilizador (recetor) a quem esta notificação pertence.
     *
     * Define uma relação muitos-para-um:
     * uma Notification pertence a um User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtém os detalhes específicos (UpdateNotification) desta notificação.
     *
     * Define uma relação um-para-um:
     * uma Notification tem exatamente um UpdateNotification.
     */
    public function details(): HasOne
    {
        // O Model 'UpdateNotification' tem a chave estrangeira 'notification_id'
        return $this->hasOne(UpdateNotification::class, 'notification_id');
    }
}