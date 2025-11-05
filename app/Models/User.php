<?php

namespace App\Models;

// Importar classes necessárias para Relações e Autenticação
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable; // Importante para o Login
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
}