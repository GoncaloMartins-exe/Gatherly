<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne; 

class Notification extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $table = 'notification'; 

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null; 

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'is_read',
        'priority', 
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'is_read' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém o utilizador a quem esta notificação pertence.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtém os UpdateNotification desta notificação.
     */
    public function details(): HasOne
    {
        // O Model 'UpdateNotification' tem a chave estrangeira 'notification_id'
        return $this->hasOne(UpdateNotification::class, 'notification_id');
    }
}