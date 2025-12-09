<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\UpdateNotification;
use Illuminate\Support\Facades\DB;
use Exception;

class NotificationService
{
    public static function send($userId, $type, $message, $relatedEntityId = null, $priority = 'medium')
    {
        return DB::transaction(function () use ($userId, $type, $message, $relatedEntityId, $priority) {

            // 1. Inserir na tabela Notification
            $notification = Notification::create([
                'user_id' => $userId,
                'is_read' => false,
                'priority' => strtolower($priority),
            ]);

            // 2. Preparar dados da tabela UpdateNotification
            $detailData = [
                'notification_id' => $notification->id,
                'type' => $type,
                'message' => $message,
                'event_id' => null,
                'poll_id' => null,
                'comment_id' => null,
                'invitation_id' => null,
            ];

            // 3. Mapeamento 
            match ($type) {
                // Todos os tipos relacionados com Eventos
                'eventupdate',
                'event_update_request',  
                'event_approval_request',
                'event_update_accepted',  
                'event_update_rejected', 
                'event_edited',         
                'participant_added',    
                'ticket_gift',
                'file_uploaded',
                'event_cancelled'          
                => $detailData['event_id'] = $relatedEntityId,

                // Votações
                'poll' => $detailData['poll_id'] = $relatedEntityId,

                // Comentários
                'comment', 'comment_vote' => $detailData['comment_id'] = $relatedEntityId,

                // Convites
                'invitation' => $detailData['invitation_id'] = $relatedEntityId,

                default => throw new Exception("Tipo de notificação inválido: $type"),
            };

            // 4. Inserir na tabela filha
            UpdateNotification::create($detailData);

            return $notification;
        });
    }
}