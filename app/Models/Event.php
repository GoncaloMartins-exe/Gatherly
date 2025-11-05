<?php

namespace App\Models;

// Importar classes de Model e Relações
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'event'; // Confirmado: 'event' em minúsculo

    /**
     * Desativa os timestamps 'created_at' e 'updated_at' automáticos do Laravel.
     * O teu schema tem 'created_at' com um 'DEFAULT', que a BD tratará.
     */
    public $timestamps = false;

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'visibility', // O teu ENUM
        'status',     // O teu ENUM
        'capacity',
        'price',
        'creator_id', // A chave estrangeira para o User
    ];

    /**
     * Converte atributos para tipos de dados específicos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o utilizador (criador) a quem este evento pertence.
     *
     * Define uma relação muitos-para-um:
     * um Event pertence a exatamente um User.
     */
    public function creator(): BelongsTo
    {
        // Este Model ('Event') tem a chave estrangeira 'creator_id'
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Obtém todos os comentários pertencentes a este evento.
     *
     * Define uma relação um-para-muitos:
     * um Event pode ter muitos Comments.
     */
    public function comments(): HasMany
    {
        // O Model 'Comment' tem a chave estrangeira 'event_id'
        return $this->hasMany(Comment::class, 'event_id');
    }

    /**
     * Obtém todos os convites associados a este evento.
     *
     * Define uma relação um-para-muitos.
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class, 'event_id');
    }
}