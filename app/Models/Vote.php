<?php

namespace App\Models; // Corrigido com barra invertida

// Importar classes de Model e Relações
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'vote'; // 'vote' em minúsculo

    /**
     * Desativa os timestamps 'created_at' e 'updated_at' automáticos do Laravel.
     * O teu schema tem 'voted_at' com um 'DEFAULT'.
     */
    public $timestamps = true;
    const CREATED_AT = 'voted_at';
    const UPDATED_AT = null; // Não temos 'updated_at'
    
    /**
     * Informa o Eloquent que a chave primária não é um 'id' auto-incrementado.
     * A tua tabela tem uma chave primária composta (user_id, option_id).
     */
    public $incrementing = false;

    /**
     * Define a chave primária composta.
     * Nota: O Eloquent tem limitações com chaves compostas,
     * mas isto é útil para certas operações.
     *
     * @var array
     */
    protected $primaryKey = ['user_id', 'option_id'];

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'option_id',
    ];

    /**
     * Converte atributos para tipos de dados específicos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'voted_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o utilizador (voter) que fez este voto.
     *
     * Define uma relação muitos-para-um:
     * um Vote pertence a exatamente um User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtém a opção (PollOption) que foi votada.
     *
     * Define uma relação muitos-para-um:
     * um Vote pertence a exatamente uma PollOption.
     */
    public function option(): BelongsTo
    {
        return $this->belongsTo(PollOption::class, 'option_id');
    }
}