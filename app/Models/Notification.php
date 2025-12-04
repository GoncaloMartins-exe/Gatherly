<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    // CORREÇÃO CRÍTICA: PostgreSQL guarda nomes sem aspas em minúsculas
    protected $table = 'notification'; 
    
    protected $primaryKey = 'id'; 

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null; 

    protected $fillable = [
        'user_id',
        'is_read',
        'priority',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function details(): HasOne
    {
        // A FK na tabela filha chama-se notification_id
        return $this->hasOne(UpdateNotification::class, 'notification_id');
    }
}