<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CommentController extends Controller
{
    use AuthorizesRequests;
    
    public function store(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);
        
        $this->authorize('create', [Comment::class, $event]);

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        Comment::create([
            'content' => $request->content,
            'user_id' => Auth::id(),
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Comentário adicionado com sucesso!');
    }

    public function update(Request $request, Event $event, Comment $comment)
    {
        if ($comment->event_id !== $event->id) {
            abort(404);
        }

        $this->authorize('update', $comment);

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment->update([
            'content' => $request->content,
        ]);

        return back()->with('success', 'Comentário atualizado com sucesso!');
    }

    public function destroy(Event $event, Comment $comment)
    {
        if ($comment->event_id !== $event->id) {
            abort(404);
        }

        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Comentário eliminado com sucesso!');
    }
}