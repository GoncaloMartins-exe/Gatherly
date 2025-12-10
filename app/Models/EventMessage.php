<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventMessage extends Model
{
    use HasFactory;

    protected $table = 'event_messages';

    protected $fillable = [
        'event_id',
        'subject',
        'content',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}