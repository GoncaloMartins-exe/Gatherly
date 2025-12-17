<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use App\Models\Poll;

class PollController extends Controller
{
    public function store(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        if ($event->status === 'cancelled') {
            return back()->with('error', 'Não é possível criar sondagens num evento cancelado.');
        }

        if ($event->creator_id !== Auth::id()) {
            abort(403, 'Não tens permissão para criar sondagens neste evento.');
        }

        $request->validate([
            'content' => 'required|string|max:1024',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255',
        ]);

        Poll::createPoll($event, $request->content, $request->options);

        return back()->with('success', 'Votação criada e participantes notificados.');
    }

    public function vote(Request $request, Poll $poll)
    {
        $result = $poll->castVote(Auth::user(), $request->option_id);

        $type = ($result['status'] === 'success') ? 'success' : 'error';
        return back()->with($type, $result['msg']);
    }

    public function destroy(Poll $poll)
    {
        $user = Auth::user();
        if ($user->id !== $poll->event->creator_id && !$user->roles->contains('name', 'admin')) {
            return back()->with('error', 'Não tens permissão para eliminar esta votação.');
        }

        $poll->delete();
        return back()->with('success', 'Votação eliminada com sucesso.');
    }

    public function close(Poll $poll)
    {
        $user = Auth::user();
        if ($user->id !== $poll->event->creator_id && !$user->roles->contains('name', 'admin')) {
            return back()->with('error', 'Não tens permissão para fechar esta votação.');
        }

        $poll->update(['is_open' => false]);
        return back()->with('success', 'A votação foi fechada com sucesso.');
    }
}