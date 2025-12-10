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

        return $query->whereRaw("tsvectors @@ plainto_tsquery('english', ?)", [$term])
            ->orderByRaw("ts_rank(tsvectors, plainto_tsquery('english', ?)) DESC", [$term]);
    }

    public function scopeFilterByLocation($query, $location)
    {
        if ($location) {
            return $query->whereRaw("to_tsvector('english', location) @@ to_tsquery('english', ?)", [$location . ':*']);
        }
        return $query;
    }

    public function scopeFilterByPrice($query, $priceType, $min = null, $max = null)
    {
        if ($priceType === 'free') {
            return $query->where('price', 0);
        } elseif ($priceType === 'paid') {
            $query->where('price', '>', 0);
            
            if ($min !== null && is_numeric($min)) {
                $query->where('price', '>=', $min);
            }
            if ($max !== null && is_numeric($max)) {
                $query->where('price', '<=', $max);
            }
            return $query;
        }
        return $query;
    }

    public function scopeSortBy($query, $sortOption)
    {
        return match ($sortOption) {
            'date_asc' => $query->orderBy('start_date', 'asc'),     
            'date_desc' => $query->orderBy('start_date', 'desc'),    
            'created_desc' => $query->orderBy('created_at', 'desc'), 
            'price_asc' => $query->orderBy('price', 'asc'),         
            'price_desc' => $query->orderBy('price', 'desc'),    
            default => $query->orderBy('start_date', 'asc'),      
        };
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

    public function messages()
    {
        return $this->hasMany(EventMessage::class)->orderBy('created_at', 'desc');
    }
}