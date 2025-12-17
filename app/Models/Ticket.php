<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Services\NotificationService; // Importante para a notificação

class Ticket extends Model
{
    use HasFactory;

    protected $table = 'ticket';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'event_id',
        'status',
        'purchase_date',
    ];

    protected $casts = [
        'purchase_date' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class, 'ticket_id'); 
    }

    /**
     * Executa a compra do bilhete via Stored Procedure e envia notificação.
     */
    public static function purchase(User $user, int $eventId, string $paymentMethod)
    {
        // 1. Executar a Stored Procedure
        DB::statement('SELECT purchase_ticket(?, ?, ?)', [
            $user->id,
            $eventId,
            $paymentMethod
        ]);

        // 2. Lógica de Notificação
        $event = Event::select('id', 'title', 'creator_id')->find($eventId);

        if ($event && $event->creator_id !== $user->id) {
            NotificationService::send(
                userId: $event->creator_id,
                type: 'participant_added',
                message: "O utilizador {$user->name} comprou bilhete e juntou-se a '{$event->title}'.",
                relatedEntityId: $event->id,
                priority: 'high'
            );
        }
        
        return true;
    }
}