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
            
            // 1. Inserir na tabela Notification (tabela pai)
            $notification = Notification::create([
                'user_id' => $userId,
                'is_read' => false,
                'priority' => strtolower($priority), 
            ]);

            // 2. Preparar dados da tabela UpdateNotification (tabela filha)
            $detailData = [
                'notification_id' => $notification->id, 
                'type' => $type, 
                'message' => $message,
                'event_id' => null,
                'poll_id' => null,
                'comment_id' => null,
                'invitation_id' => null,
            ];

            // 3. Mapear FK
            match ($type) {
                'eventupdate' => $detailData['event_id'] = $relatedEntityId,
                'poll'        => $detailData['poll_id'] = $relatedEntityId,
                'comment'     => $detailData['comment_id'] = $relatedEntityId,
                'invitation'  => $detailData['invitation_id'] = $relatedEntityId,
                default       => throw new Exception("Tipo inválido: $type"),
            };

            // 4. Inserir na tabela filha
            UpdateNotification::create($detailData);

            return $notification;
        });
    }
}