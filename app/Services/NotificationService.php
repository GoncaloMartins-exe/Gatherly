<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\UpdateNotification;
use Illuminate\Support\Facades\DB;
use App\Events\NewNotification;
use Exception;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public static function send($userId, $type, $message, $relatedEntityId = null, $priority = 'medium')
    {
        // PASSO 1: Operações de Base de Dados
        $notification = DB::transaction(function () use ($userId, $type, $message, $relatedEntityId, $priority) {

            // 1. Inserir na tabela Notification
            $newNotification = Notification::create([
                'user_id' => $userId,
                'is_read' => false,
                'priority' => strtolower($priority),
            ]);

            // 2. Preparar dados da tabela UpdateNotification
            $detailData = [
                'notification_id' => $newNotification->id,
                'type' => $type,
                'message' => $message,
                'event_id' => null,
                'poll_id' => null,
                'comment_id' => null,
                'invitation_id' => null,
            ];

            // 3. Mapeamento
            match ($type) {
                'eventupdate',
                'event_update_request',
                'event_approval_request',
                'event_update_accepted',
                'event_update_rejected',
                'event_edited',
                'participant_added',
                'ticket_gift',
                'file_uploaded',
                'event_cancelled',
                'event_message',
                'chat_message'
                => $detailData['event_id'] = $relatedEntityId,

                'poll' => $detailData['poll_id'] = $relatedEntityId,

                'comment', 'comment_vote' => $detailData['comment_id'] = $relatedEntityId,

                'invitation' => $detailData['invitation_id'] = $relatedEntityId,

                default => throw new Exception("Tipo de notificação inválido: $type"),
            };

            // 4. Inserir na tabela filha
            UpdateNotification::create($detailData);

            return $newNotification;
        });

        // PASSO 2: Operações Externas / Rede
        try {
            event(new NewNotification($userId, $message));
        } catch (Exception $e) {
            Log::error('Erro ao enviar notificação Pusher: ' . $e->getMessage());
        }

        return $notification;
    }
}