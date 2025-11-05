<?php

namespace App\Models;

// Importar classes de Model e Relações
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importar HasMany

class Poll extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'poll'; // 'poll' em minúsculo

    /**
     * Desativa os timestamps 'created_at' e 'updated_at' automáticos do Laravel.
     * O teu schema tem 'created_at' com um 'DEFAULT'.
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
        'is_open',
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
            'is_open' => 'boolean', // importante para o 'is_open'
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o evento ao qual esta poll (sondagem) pertence.
     *
     * Define uma relação muitos-para-um:
     * uma Poll pertence a exatamente um Event.
     */
    public function event(): BelongsTo
    {
        // Este Model ('Poll') tem a chave estrangeira 'event_id'
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Obtém todas as opções de resposta (PollOption) desta poll.
     *
     * Define uma relação um-para-muitos:
     * uma Poll pode ter muitas PollOptions.
     */
    public function options(): HasMany
    {
        // O Model 'PollOption' tem a chave estrangeira 'poll_id'
        return $this->hasMany(PollOption::class, 'poll_id');
    }
}