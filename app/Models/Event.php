<?php

namespace App\Models;

// Importar classes de Model e Relações
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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

    /**
     * Obtém todas as polls (sondagens) associadas a este evento.
     *
     * Define uma relação um-para-muitos:
     * um Event pode ter muitas Polls.
     */
    public function polls(): HasMany
    {
        // O Model 'Poll' tem a chave estrangeira 'event_id'
        return $this->hasMany(Poll::class, 'event_id');
    }

    /**
     * Obtém todos os utilizadores (Users) que 'pertencem' a este evento (attendees).
     *
     * Define uma relação muitos-para-muitos (Many-to-Many).
     */
    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,       // O Model relacionado
            'userevent',       // O nome da tabela pivot
            'event_id',        // A chave estrangeira deste Model (Event) na pivot
            'user_id'          // A chave estrangeira do Model (User) na pivot
        )
        ->withPivot('status') // Diz ao Laravel para também ir buscar a coluna 'status'
        ->withTimestamps('joined_at'); // Diz ao Laravel para ir buscar o 'joined_at'
    }

    /**
     * Obtém todas as categorias (Categories) a que este evento pertence.
     *
     * Define uma relação muitos-para-muitos (Many-to-Many).
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,   // O Model relacionado
            'eventcategory',   // O nome da tabela pivot
            'event_id',        // A chave estrangeira deste Model (Event) na pivot
            'category_id'      // A chave estrangeira do Model (Category) na pivot
        );
    }

    /**
     * Obtém todos os bilhetes (Tickets) vendidos para este evento.
     *
     * Define uma relação um-para-muitos.
     */
    public function tickets(): HasMany
    {
        // O Model 'Ticket' tem a chave estrangeira 'event_id'
        return $this->hasMany(Ticket::class, 'event_id');
    }

    /**
     * Obtém todos os ficheiros (Files) associados a este evento.
     *
     * Define uma relação um-para-muitos.
     */
    public function files(): HasMany
    {
        // O Model 'File' tem a chave estrangeira 'event_id'
        return $this->hasMany(File::class, 'event_id');
    }

    /**
     * Obtém todos os reports (Reports) feitos contra este evento.
     *
     * Define uma relação um-para-muitos.
     */
    public function reportsReceived(): HasMany
    {
        // O Model 'Report' tem a chave estrangeira 'event_id'
        return $this->hasMany(Report::class, 'event_id');
    }
}