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

    protected $table = 'event';
    public $timestamps = false;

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
        'requires_approval',
        'latitude', 
        'longitude',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'created_at' => 'datetime',
            'requires_approval' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function isOwner($user)
    {
        if (!$user)
            return false;
        return $this->creator_id === $user->id;
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'event_id');
    }
    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class, 'event_id');
    }
    public function polls(): HasMany
    {
        return $this->hasMany(Poll::class, 'event_id');
    }
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'event_id');
    }
    public function files(): HasMany
    {
        return $this->hasMany(File::class, 'event_id');
    }
    public function reportsReceived(): HasMany
    {
        return $this->hasMany(Report::class, 'event_id');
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
            ->withPivot('status', 'joined_at');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'eventcategory', 'event_id', 'category_id');
    }
    public function scopeSearch($query, $term)
    {
        if (!$term)
            return $query;
        $searchQuery = "plainto_tsquery('english', ?)";
        $vector = "setweight(to_tsvector('english', coalesce(title, '')), 'A') || 
                   setweight(to_tsvector('english', coalesce(description, '')), 'B')";
        return $query->selectRaw("*, ts_rank($vector, $searchQuery) as rank", [$term])
            ->whereRaw("$vector @@ $searchQuery", [$term])
            ->orderBy('rank', 'desc');
    }

    public function hasValidTicket($userId)
    {
        if (!$userId)
            return false;

        return Ticket::where('event_id', $this->id)
            ->where('user_id', $userId)
            ->where('status', '!=', 'cancelled')
            ->exists();
    }

    /**
     * Retorna o URL da imagem de capa.
     */
    public function getEventImage()
    {
        if ($this->image_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->image_path)) {
            return asset('storage/' . $this->image_path);
        }
        return 'https://placehold.co/1200x500/e9ecef/495057?text=Sem+Imagem';
    }

}