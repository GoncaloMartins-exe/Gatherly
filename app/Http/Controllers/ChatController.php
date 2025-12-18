<?php

namespace App\Http\Controllers;

use App\Events\NewGroupMessage;
use App\Models\Event;
use App\Models\GroupMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Mostrar a página do chat
     */
    public function show($id)
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        // 1. Verificação de Segurança 
        if (!$this->canAccessChat($user, $event)) {
            return redirect()->route('events.show', $id)
                ->with('error', 'Apenas participantes confirmados podem aceder ao chat.');
        }

        // 2. Marcar como lido ao ENTRAR
        $this->markAsRead($user, $id);

        // 3. Carregar mensagens
        $messages = GroupMessage::where('event_id', $id)
            ->with('user')
            ->orderBy('created_at', 'asc') 
            ->take(100)
            ->get();

        return view('pages.chat', compact('event', 'messages'));
    }

    /**
     * Enviar mensagem 
     */
    public function sendMessage(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        if (!$this->canAccessChat($user, $event)) {
            return response()->json(['error' => 'Não autorizado'], 403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:500',
        ]);

        // 1. Guardar mensagem
        $message = GroupMessage::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'content' => $validated['content'],
        ]);

        // 2. arcar como lido ao ENVIAR também
        $this->markAsRead($user, $id);

        // 3. Disparar Evento Pusher
        broadcast(new NewGroupMessage($message))->toOthers();

        // 4. Enviar Notificações
        $recipients = $event->attendees()
            ->where('userevent.status', 'confirmed')
            ->where('users.id', '!=', $user->id)
            ->pluck('users.id');

        if ($event->creator_id !== $user->id && !$recipients->contains($event->creator_id)) {
            $recipients->push($event->creator_id);
        }

        foreach ($recipients as $recipientId) {
            \App\Services\NotificationService::send(
                userId: $recipientId,
                type: 'chat_message',
                message: "Nova mensagem de {$user->name} no chat de '{$event->title}'",
                relatedEntityId: $event->id,
                priority: 'low' 
            );
        }

        return response()->json([
            'success' => true,
            'message' => $message->load('user')
        ]);
    }

    /**
     * Método Auxiliar para marcar como lido 
     */
    private function markAsRead($user, $eventId)
    {
        if ($user->events()->where('event_id', $eventId)->exists()) {
            $user->events()->updateExistingPivot($eventId, [
                'last_read_at' => now(),
            ]);
        }
    }

    /**
     * Helper para verificar permissões
     */
    private function canAccessChat($user, $event)
    {
        if ($user->isAdmin()) return true;
        if ($event->creator_id === $user->id) return true;

        return $event->attendees()
            ->where('user_id', $user->id)
            ->wherePivot('status', 'confirmed')
            ->exists();
    }
}