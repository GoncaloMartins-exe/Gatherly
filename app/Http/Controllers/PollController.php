<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Event;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\Vote;

class PollController extends Controller
{
    public function store(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        if ($event->creator_id !== auth()->id()) {
            abort(403, '');
        }

        $request->validate([
            'content' => 'required|string|max:1024',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255',
        ]);

        // Create poll
        $poll = Poll::create([
            'content' => $request->content,
            'event_id' => $eventId,
        ]);

        // Pool Options
        foreach ($request->options as $option) {
            PollOption::create([
                'poll_id' => $poll->id,
                'option_text' => $option,
            ]);
        }

        return redirect()->back()->with('success', 'Votação Criada');
    }

    public function vote(Request $request, Poll $poll)
    {
        $isConfirmed = $poll->event->attendees()
                            ->where('user_id', Auth::id())
                            ->wherePivot('status', 'confirmed')
                            ->exists();

        if (!$isConfirmed) {
            return back()->with('error', 'Apenas participantes confirmados podem votar.');
        }

        $option = $poll->options()->findOrFail($request->option_id);

        if (Vote::where('user_id', auth()->id())->whereIn('option_id', $poll->options->pluck('id'))->exists()) {
            return back()->with('error', 'Já votaste nesta votação.');
        }

        Vote::create([
            'user_id' => auth()->id(),
            'option_id' => $option->id,
        ]);

        return back()->with('success', 'Voto registado com sucesso!');
    }
    
    public function destroy(Poll $poll)
    {
        $user = Auth::user();

        // Only the event creator or admin can delete
        if ($user->id !== $poll->event->creator_id && !$user->roles->contains('name', 'admin')) {
            return redirect()->back()->with('error', 'Não tens permissão para eliminar esta votação.');
        }

        $poll->delete();

        return redirect()->back()->with('success', 'Votação eliminada com sucesso.');
    }

    public function close(Poll $poll)
    {
        $user = Auth::user();
        if ($user->id !== $poll->event->creator_id && !$user->roles->contains('name', 'admin')) {
            return redirect()->back()->with('error', 'Não tens permissão para fechar esta votação.');
        }

        $poll->update(['is_open' => false]);

        return redirect()->back()->with('success', 'A votação foi fechada com sucesso.');
    }
}
