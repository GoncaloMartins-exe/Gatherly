<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventMessageController extends Controller
{
    public function store(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        if ($event->creator_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Não tens permissão para publicar avisos.');
        }

        $request->validate([
            'content' => 'required|string|max:1000',
            'subject' => 'nullable|string|max:255',
        ]);

        EventMessage::create([
            'event_id' => $event->id,
            'subject' => $request->input('subject'),
            'content' => $request->input('content'),
        ]);

        return redirect()->back()->with('success', 'Aviso publicado com sucesso!');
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