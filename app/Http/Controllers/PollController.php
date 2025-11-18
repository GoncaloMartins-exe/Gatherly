<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Poll;
use App\Models\PollOption;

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
}
