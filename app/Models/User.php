<?php

namespace App\Models;

// Importar classes necessárias para Relações e Autenticação
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable; // Importante para o Login
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'users'; // Confirmado: 'users' em minúsculo

    /**
     * Desativa os timestamps 'created_at' e 'updated_at' automáticos do Laravel.
     * O teu schema tem 'created_at' com um 'DEFAULT', que a BD tratará.
     */
    public $timestamps = false;

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * Protege contra vulnerabilidades ao permitir que apenas
     * estas colunas sejam preenchidas com métodos como User::create().
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password_hash', // Nota: Normalmente não pomos a password aqui, mas sim num 'mutator'.
                         // Mas para o Auth Manual (Secção 6) é mais simples.
        'profile_picture',
        'bio',
    ];

    /**
     * Os atributos que devem ser escondidos na serialização (ex: em JSON/APIs).
     * Essencial para segurança.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password_hash',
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
            // O 'password_hash' será tratado pelo 'getAuthPassword'
        ];
    }

    /**
     * Informa o sistema de Autenticação do Laravel
     * qual é o nome da coluna que contém a password "hashada".
     *
     * (Necessário para a Secção 6: Manual Authentication)
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash'; // O nome exato da nossa coluna de password
    }

    /*
    |--------------------------------------------------------------------------
    | Relações (Como no template Card.php)
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém os eventos que este utilizador criou.
     *
     * Define uma relação um-para-muitos:
     * um User pode criar muitos Events.
     */
    public function createdEvents(): HasMany
    {
        // O Model 'Event' tem uma chave estrangeira 'creator_id'
        return $this->hasMany(Event::class, 'creator_id');
    }

    /**
     * Obtém os comentários que este utilizador publicou.
     *
     * Define uma relação um-para-muitos:
     * um User pode ter muitos Comments.
     */
    public function comments(): HasMany
    {
        // O Model 'Comment' tem uma chave estrangeira 'user_id'
        return $this->hasMany(Comment::class, 'user_id');
    }

    /**
     * Obtém os convites que este utilizador enviou.
     *
     * Define uma relação um-para-muitos.
     */
    public function invitationsSent(): HasMany
    {
        return $this->hasMany(Invitation::class, 'sender_id');
    }

    /**
     * Obtém os convites que este utilizador recebeu.
     *
     * Define uma relação um-para-muitos.
     */
    public function invitationsReceived(): HasMany
    {
        return $this->hasMany(Invitation::class, 'receiver_id');
    }

    /**
     * Obtém todos os papéis (Roles) deste utilizador.
     *
     * Define uma relação muitos-para-muitos (Many-to-Many).
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,     // O Model relacionado
            'userrole',      // O nome da tabela pivot
            'user_id',       // A chave estrangeira deste Model (User) na pivot
            'role_id'        // A chave estrangeira do Model (Role) na pivot
        );
    }

    /**
     * Obtém todas as opções de poll (PollOptions) em que este utilizador votou.
     *
     * Define uma relação muitos-para-muitos (Many-to-Many).
     * 'withTimestamps' é usado se a pivot tem timestamps (a 'vote' tem 'voted_at').
     */
    public function votedOptions(): BelongsToMany
    {
        return $this->belongsToMany(
            PollOption::class, // O Model relacionado
            'vote',            // O nome da tabela pivot
            'user_id',         // A chave estrangeira deste Model (User) na pivot
            'option_id'        // A chave estrangeira do Model (PollOption) na pivot
        )->withTimestamps('voted_at'); // Informa o Laravel sobre o 'voted_at'
    }

    /**
     * Obtém todos os eventos (Events) aos quais este utilizador 'pertence' (attendee).
     *
     * Define uma relação muitos-para-muitos (Many-to-Many).
     * A tabela 'userevent' é a pivot.
     */
    public function attendedEvents(): BelongsToMany
    {
        return $this->belongsToMany(
            Event::class,      // O Model relacionado
            'userevent',       // O nome da tabela pivot
            'user_id',         // A chave estrangeira deste Model (User) na pivot
            'event_id'         // A chave estrangeira do Model (Event) na pivot
        )
        ->withPivot('status') // Diz ao Laravel para também ir buscar a coluna 'status'
        ->withTimestamps('joined_at'); // Diz ao Laravel para ir buscar o 'joined_at'
    }

    /**
     * Obtém todos os bilhetes (Tickets) que este utilizador comprou.
     *
     * Define uma relação um-para-muitos.
     */
    public function tickets(): HasMany
    {
        // O Model 'Ticket' tem a chave estrangeira 'user_id'
        return $this->hasMany(Ticket::class, 'user_id');
    }

    /**
     * Obtém todos os reports (Reports) que este utilizador fez.
     *
     * Define uma relação um-para-muitos.
     */
    public function reportsMade(): HasMany
    {
        // O Model 'Report' tem a chave estrangeira 'reporter_user_id'
        return $this->hasMany(Report::class, 'reporter_user_id');
    }

    /**
     * Obtém todas as notificações (Notifications) deste utilizador.
     *
     * Define uma relação um-para-muitos.
     */
    public function notifications(): HasMany
    {
        // O Model 'Notification' tem a chave estrangeira 'user_id'
        // Ordena por 'created_at' descendente para mostrar as mais recentes primeiro.
        return $this->hasMany(Notification::class, 'user_id')->orderBy('created_at', 'DESC');
    }
}