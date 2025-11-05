<?php

namespace App\Models;

// Importar classes de Model e Relações
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importar HasMany
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PollOption extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'polloption'; // 'polloption' em minúsculo

    /**
     * Desativa os timestamps 'created_at' e 'updated_at' automáticos do Laravel.
     * Esta tabela não tem timestamps no teu schema.
     */
    public $timestamps = false;

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'poll_id',
        'option_text',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém a poll (sondagem) a que esta opção pertence.
     *
     * Define uma relação muitos-para-um:
     * uma PollOption pertence a exatamente uma Poll.
     */
    public function poll(): BelongsTo
    {
        // Este Model ('PollOption') tem a chave estrangeira 'poll_id'
        return $this->belongsTo(Poll::class, 'poll_id');
    }

    /**
     * Obtém todos os votos (Vote) para esta opção.
     *
     * Define uma relação um-para-muitos:
     * uma PollOption pode ter muitos Votes.
     */
    public function votes(): HasMany
    {
        // O Model 'Vote' tem a chave estrangeira 'option_id'
        return $this->hasMany(Vote::class, 'option_id');
    }
    
    /**
     * Obtém todos os utilizadores (Users) que votaram nesta opção.
     *
     * Define uma relação muitos-para-muitos (Many-to-Many).
     */
    public function voters(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,       // O Model relacionado
            'vote',            // O nome da tabela pivot
            'option_id',       // A chave estrangeira deste Model (PollOption) na pivot
            'user_id'          // A chave estrangeira do Model (User) na pivot
        )->withTimestamps('voted_at'); // Informa o Laravel sobre o 'voted_at'
    }
}