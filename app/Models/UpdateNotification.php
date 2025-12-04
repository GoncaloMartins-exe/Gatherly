<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UpdateNotification extends Model
{
    use HasFactory;

    // CORREÇÃO CRÍTICA: Tudo minúsculo para o Postgres encontrar a tabela
    protected $table = 'updatenotification';
    
    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'notification_id',
        'type',
        'message',
        'event_id',
        'poll_id',
        'comment_id',
        'invitation_id'
    ];

    public function notification(): BelongsTo
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }
    
    public function event() { return $this->belongsTo(Event::class, 'event_id'); }
    public function poll() { return $this->belongsTo(Poll::class, 'poll_id'); }
    public function comment() { return $this->belongsTo(Comment::class, 'comment_id'); }
    public function invitation() { return $this->belongsTo(Invitation::class, 'invitation_id'); }
}