<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'comment'; 

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    /**
     * @var list<string>
     */

    protected $fillable = [
        'content',
        'user_id',
        'event_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o utilizador (autor) a quem o comentário pertence.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtém o evento a que o comentário pertence.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Votos nos comentários
    |--------------------------------------------------------------------------
    */

    public function votes(): HasMany
    {
        return $this->hasMany(CommentVote::class, 'comment_id');
    }

    // Conta quantos likes tem
    public function upvotesCount()
    {
        return $this->votes()->where('is_upvote', true)->count();
    }

    // Conta quantos dislikes tem
    public function downvotesCount()
    {
        return $this->votes()->where('is_upvote', false)->count();
    }

    public function getUserVoteAttribute()
    {
        if (!auth()->check()) return null;
        
        $vote = $this->votes->where('user_id', auth()->id())->first();
        
        if (!$vote) return null;
        return $vote->is_upvote ? 'up' : 'down';
    }
}