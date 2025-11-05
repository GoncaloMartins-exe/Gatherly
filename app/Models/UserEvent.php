<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserEvent extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'userevent'; // 'userevent' em minúsculo

    /**
     * Temos 'joined_at' como o nosso 'created_at'.
     */
    public $timestamps = true;
    const CREATED_AT = 'joined_at';
    const UPDATED_AT = null; // Não temos 'updated_at'

    /**
     * Informa o Eloquent que a chave primária não é um 'id' auto-incrementado.
     */
    public $incrementing = false;

    /**
     * Define a chave primária composta.
     *
     * @var array
     */
    protected $primaryKey = ['event_id', 'user_id'];

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'user_id',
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
            'joined_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o utilizador (attendee) desta entrada.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtém o evento desta entrada.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}