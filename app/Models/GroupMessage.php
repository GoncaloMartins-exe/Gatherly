<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupMessage extends Model
{
    use HasFactory;

    protected $table = 'group_messages';

    protected $fillable = [
        'event_id',
        'user_id',
        'content',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Quem enviou a mensagem
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A que evento pertence
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}