<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'event';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'location',
        'visibility', 
        'status',    
        'capacity',
        'price',
        'creator_id',
    ];

    /**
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
     * Obtém o utilizador a quem o evento pertence.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * Verifica se o utilizador passado é o dono deste evento.
     */
    public function isOwner($user)
    {
        if (!$user) {
            return false;
        }
        return $this->creator_id === $user->id;
    }

    /**
     * Obtém todos os comentários pertencentes a este evento.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'event_id');
    }

    /**
     * Obtém todos os convites associados a este evento.
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class, 'event_id');
    }

    /**
     * Obtém todas as polls associadas a este evento.
     */
    public function polls(): HasMany
    {
        return $this->hasMany(Poll::class, 'event_id');
    }

    /**
     * Obtém todos os users que são attendes deste evento
     */
    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,      
            'userevent',      
            'event_id',      
            'user_id'        
        )
        ->withPivot('status', 'joined_at') 
        ->as('membership'); 
    }

    /**
     * Obtém todas as categorias a que este evento pertence.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,   
            'eventcategory',   
            'event_id',        
            'category_id'    
        );
    }

    /**
     * Obtém todos os bilhetes vendidos para este evento.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'event_id');
    }

    /**
     * Obtém todos os ficheiros associados a este evento.
     */
    public function files(): HasMany
    {
        return $this->hasMany(File::class, 'event_id');
    }

    /**
     * Obtém todos os reports feitos contra este evento.
     */
    public function reportsReceived(): HasMany
    {
        return $this->hasMany(Report::class, 'event_id');
    }

    public function scopeSearch($query, $term)
    {
        if (!$term) {
            return $query;
        }

        $searchQuery = "plainto_tsquery('english', ?)";

        $vector = "setweight(to_tsvector('english', coalesce(title, '')), 'A') || 
                   setweight(to_tsvector('english', coalesce(description, '')), 'B')";

        return $query->selectRaw("*, ts_rank($vector, $searchQuery) as rank", [$term])
                     ->whereRaw("$vector @@ $searchQuery", [$term])
                     ->orderBy('rank', 'desc');
    }
}