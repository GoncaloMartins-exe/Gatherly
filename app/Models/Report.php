<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'report'; 

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null; 

    /**
     * @var list<string>
     */
    protected $fillable = [
        'event_id',
        'comment_id',
        'reporter_user_id',
        'reason', 
        'details',
        'status', 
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
     * Obtém o evento que foi reportado.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Obtém o comentário que foi reportado (Opcional).
     */
    public function comment(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'comment_id');
    }

    /**
     * Obtém o utilizador que fez o report.
     */
    public function reporter(): BelongsTo
    {
        // A chave estrangeira 'reporter_user_id' aponta para um User
        return $this->belongsTo(User::class, 'reporter_user_id');
    }
}