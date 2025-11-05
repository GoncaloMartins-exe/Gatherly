<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PollOption extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'polloption'; 

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'poll_id',
        'option_text',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém a poll a que esta opção pertence.
     */
    public function poll(): BelongsTo
    {
        // Este Model 'PollOption' tem a chave estrangeira 'poll_id'
        return $this->belongsTo(Poll::class, 'poll_id');
    }

    /**
     * Obtém todos os votos para esta opção.
     */
    public function votes(): HasMany
    {
        // O Model 'Vote' tem a chave estrangeira 'option_id'
        return $this->hasMany(Vote::class, 'option_id');
    }
    
    /**
     * Obtém todos os utilizadores que votaram nesta opção.
     */
    public function voters(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,      
            'vote',            
            'option_id',      
            'user_id'    
        )->withTimestamps('voted_at');
    }
}