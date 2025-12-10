<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\NotificationService; // Importação Obrigatória

class EventMessageController extends Controller
{
    public function store(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        // Verifica se é o dono do evento
        if ($event->creator_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Não tens permissão para publicar avisos.');
        }

        $request->validate([
            'content' => 'required|string|max:1000',
            'subject' => 'nullable|string|max:255',
        ]);

        // 1. Criar a Mensagem na Base de Dados
        $message = EventMessage::create([
            'event_id' => $event->id,
            'subject' => $request->input('subject'),
            'content' => $request->input('content'),
        ]);

        // 2. Enviar Notificações aos Participantes
        $attendees = $event->attendees()
            ->where('userevent.status', 'confirmed') 
            ->get();

        $notificationSubject = $request->input('subject') ? ': ' . $request->input('subject') : '';

        foreach ($attendees as $attendee) {
            // Evita notificar o próprio criador
            if ($attendee->id !== Auth::id()) {
                NotificationService::send(
                    $attendee->id,                  
                    'event_message',                
                    "Novo aviso no evento '{$event->title}'{$notificationSubject}", 
                    $event->id,                 
                    'medium'                       
                );
            }
        }

        return redirect()->back()->with('success', 'Aviso publicado e participantes notificados!');
    }

    public function destroy($id)
    {
        $message = EventMessage::findOrFail($id);
        
        if ($message->event->creator_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Não autorizado.');
        }

        $message->delete();

        return redirect()->back()->with('success', 'Aviso removido.');
    }
}