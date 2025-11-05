<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UpdateNotification extends Model
{
    use HasFactory;

    /**
     * A tabela da base de dados associada ao model.
     *
     * @var string
     */
    protected $table = 'updatenotification'; // 'updatenotification' em minúsculo

    /**
     * O teu schema não tem timestamps para esta tabela.
     */
    public $timestamps = false; // Regra de Ouro #1

    /**
     * Os atributos que são "mass assignable" (preenchimento em massa).
     *
     * @var list<string>
     */
    protected $fillable = [
        'notification_id',
        'type', // O teu ENUM
        'message',
        'event_id',
        'poll_id',
        'comment_id',
        'invitation_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relações
    |--------------------------------------------------------------------------
    */

    /**
     * Obtém a notificação (Notification) base à qual estes detalhes pertencem.
     *
     * Define uma relação muitos-para-um:
     * um UpdateNotification pertence a uma Notification.
     */
    public function notification(): BelongsTo
    {
        // Este Model ('UpdateNotification') tem a chave estrangeira 'notification_id'
        return $this->belongsTo(Notification::class, 'notification_id');
    }

    /**
     * Obtém o evento (se for uma notificação de evento).
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    /**
     * Obtém a poll (se for uma notificação de poll).
     */
    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class, 'poll_id');
    }

    /**
     * Obtém o comentário (se for uma notificação de comentário).
     */
    public function comment(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'comment_id');
    }

    /**
     * Obtém o convite (se for uma notificação de convite).
     */
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class, 'invitation_id');
    }
}