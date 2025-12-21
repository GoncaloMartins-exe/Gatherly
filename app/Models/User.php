<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage; // Importante para gerir ficheiros

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_picture',
        'bio',
        'is_blocked',
        'google_id',
    ];

    protected $hidden = ['password', 'google_id'];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'password' => 'hashed',
            'is_blocked' => 'boolean',
        ];
    }

    // --- EVENTOS DE MODELO ---
    protected static function booted(): void
    {
        static::deleting(function ($user) {
            // Cancelar eventos criados pelo user
            $user->createdEvents()->where('status', '!=', 'cancelled')->update(['status' => 'cancelled']);

            // Apagar foto de perfil se existir e não for URL externa
            if ($user->profile_picture && !str_starts_with($user->profile_picture, 'http')) {
                Storage::disk('public')->delete($user->profile_picture);
            }
        });
    }

    // --- MÉTODOS DE AUTENTICAÇÃO ---
    public function getAuthPassword(): string
    {
        return $this->password;
    }
    public function getAuthPasswordName(): string
    {
        return 'password';
    }

    // --- RELAÇÕES ---
    public function createdEvents(): HasMany
    {
        return $this->hasMany(Event::class, 'creator_id');
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'user_id');
    }
    public function invitationsSent(): HasMany
    {
        return $this->hasMany(Invitation::class, 'sender_id');
    }
    public function invitationsReceived(): HasMany
    {
        return $this->hasMany(Invitation::class, 'receiver_id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'userrole', 'user_id', 'role_id');
    }

    public function votedOptions(): BelongsToMany
    {
        return $this->belongsToMany(PollOption::class, 'vote', 'user_id', 'option_id')->withTimestamps('voted_at');
    }

    public function attendedEvents(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'userevent', 'user_id', 'event_id')->withPivot('status', 'joined_at')->as('membership');
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'userevent', 'user_id', 'event_id')
            ->withPivot('status', 'joined_at', 'last_read_at');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }
    public function reportsMade(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_user_id');
    }
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'user_id')->orderBy('created_at', 'DESC');
    }

    // --- HELPER METHODS ---

    public function getProfileImage(): string
    {
        // 1. Se não tiver imagem, retorna o placeholder com a inicial
        if (!$this->profile_picture) {
            return 'https://placehold.co/150x150/666/fff?text=' . strtoupper(substr($this->name, 0, 1));
        }

        // 2. Lógica para imagens de Seed 
        if (str_starts_with($this->profile_picture, 'seed/')) {
            return asset($this->profile_picture);
        }

        if (str_starts_with($this->profile_picture, 'http')) {
            // Forçamos a substituição de http por https
            return str_replace('http://', 'https://', $this->profile_picture);
        }

        // 4. Uploads normais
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

    // --- BUSINESS LOGIC ---

    /**
     * Atualiza o perfil do utilizador, gerindo upload de imagens.
     */
    public function updateProfile(array $data, $imageFile = null)
    {
        // Se houver nova imagem, processa o upload e remove a antiga
        if ($imageFile) {
            // Apagar imagem antiga
            if ($this->profile_picture && !str_starts_with($this->profile_picture, 'http')) {
                if (Storage::disk('public')->exists($this->profile_picture)) {
                    Storage::disk('public')->delete($this->profile_picture);
                }
            }

            // Guardar nova imagem
            $data['profile_picture'] = $imageFile->store('profile_pictures', 'public');
        }
        $this->update($data);
    }
}