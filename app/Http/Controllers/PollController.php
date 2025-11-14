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

        // Only event creators can create polls
        if ($event->creator_id !== auth()->id()) {
            abort(403, 'Only the event creator can create polls.');
        }

        // Validate poll fields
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

        // Insert poll options
        foreach ($request->options as $option) {
            PollOption::create([
                'poll_id' => $poll->id,
                'option_text' => $option,
            ]);
        }

        return redirect()->back()->with('success', 'Poll created!');
    }
}
