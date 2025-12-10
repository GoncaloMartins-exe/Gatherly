<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * @var string
     */
    protected $table = 'users';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_picture',
        'bio',
        'is_blocked',
    ];

    /**
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'password' => 'hashed',
            'is_blocked' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function ($user) {
            
            // 1. Aceder aos eventos criados por este user
            $user->createdEvents()
                // 2. Filtrar apenas os que ainda não estão cancelados
                ->where('status', '!=', 'cancelled') 
                // 3. Atualizar o estado para 'cancelled'
                ->update(['status' => 'cancelled']);
        });
    }

    public function getAuthPassword(): string
    {
        return $this->password;
    }

    public function getAuthPasswordName(): string
    {
        return 'password';
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém os eventos que este utilizador criou.
     */
    public function createdEvents(): HasMany
    {
        // O Model 'Event' tem uma chave estrangeira 'creator_id'
        return $this->hasMany(Event::class, 'creator_id');
    }

    /**
     * Obtém os comentários que este utilizador publicou.
     */
    public function comments(): HasMany
    {
        // O Model 'Comment' tem uma chave estrangeira 'user_id'
        return $this->hasMany(Comment::class, 'user_id');
    }

    /**
     * Obtém os convites que este utilizador enviou.
     */
    public function invitationsSent(): HasMany
    {
        return $this->hasMany(Invitation::class, 'sender_id');
    }

    /**
     * Obtém os convites que este utilizador recebeu.
     */
    public function invitationsReceived(): HasMany
    {
        return $this->hasMany(Invitation::class, 'receiver_id');
    }

    /**
     * Obtém todos os roles deste utilizador.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'userrole',
            'user_id',
            'role_id'
        );
    }

    /**
     * Obtém todas as opções de PollOptions em que este utilizador votou.
     */
    public function votedOptions(): BelongsToMany
    {
        return $this->belongsToMany(
            PollOption::class,
            'vote',
            'user_id',
            'option_id'
        )->withTimestamps('voted_at');
    }

    /**
     * Obtém todos os Events aos quais este utilizador é ateendee.
     */
    public function attendedEvents(): BelongsToMany
    {
        return $this->belongsToMany(
            Event::class,
            'userevent',
            'user_id',
            'event_id'
        )
            ->withPivot('status', 'joined_at')
            ->as('membership');
    }

    /**
     * Obtém todos os bilhetes (Tickets) que este utilizador comprou.
     */
    public function tickets(): HasMany
    {
        // O Model 'Ticket' tem a chave estrangeira 'user_id'
        return $this->hasMany(Ticket::class, 'user_id');
    }

    /**
     * Obtém todos os reports (Reports) que este utilizador fez.
     */
    public function reportsMade(): HasMany
    {
        // O Model 'Report' tem a chave estrangeira 'reporter_user_id'
        return $this->hasMany(Report::class, 'reporter_user_id');
    }

    /**
     * Obtém todas as notificações (Notifications) deste utilizador.
     */
    public function notifications(): HasMany
    {
        // O Model 'Notification' tem a chave estrangeira 'user_id'
        // Ordena por 'created_at' descendente para mostrar as mais recentes primeiro.
        return $this->hasMany(Notification::class, 'user_id')->orderBy('created_at', 'DESC');
    }

    /**
     * Obtém o URL correto da foto de perfil.
     */
    public function getProfileImage(): string
    {
        if (!$this->profile_picture) {
            return 'https://placehold.co/150x150/666/fff?text=' . strtoupper(substr($this->name, 0, 1));
        }
        if (str_starts_with($this->profile_picture, 'http')) {
            return $this->profile_picture;
        }
        return asset('storage/' . $this->profile_picture);
    }

    public function isAdmin()
    {
        return $this->roles->contains('id', 2);
    }

    public function getUnreadNotificationsCountAttribute()
    {
        return $this->notifications()->where('is_read', false)->count();
    }
}