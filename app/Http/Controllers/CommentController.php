<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\NotificationService;

class CommentController extends Controller
{
    use AuthorizesRequests;

    public function vote(Request $request, $commentId)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Login necessário'], 401);
        }

        $comment = Comment::findOrFail($commentId);

        if ($comment->event && $comment->event->status === 'cancelled') {
            return response()->json(['error' => 'Evento cancelado'], 403);
        }

        $request->validate(['type' => 'required|in:up,down']);

        $isUpvote = $request->input('type') === 'up';
        $user = Auth::user();

        $existingVote = $comment->votes()->where('user_id', $user->id)->first();
        $action = '';

        if ($existingVote) {
            if ($existingVote->is_upvote === $isUpvote) {
                $existingVote->delete();
                $action = 'removed';
            } else {
                $existingVote->update(['is_upvote' => $isUpvote]); // Muda (Switch)
                $action = 'changed';
            }
        } else {
            $comment->votes()->create([ // Cria
                'user_id' => $user->id,
                'is_upvote' => $isUpvote
            ]);
            $action = 'created';
        }

        return response()->json([
            'success' => true,
            'action' => $action,
            'upvotes' => $comment->upvotesCount(),
            'downvotes' => $comment->downvotesCount(),
        ]);
    }

    public function store(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        if ($event->status === 'cancelled') {
            return back()->with('error', 'Não é possível comentar num evento cancelado.');
        }

        $event = Event::findOrFail($eventId);

        $this->authorize('create', [Comment::class, $event]);

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        // 1. Criar o comentário e guardar na variável
        $comment = Comment::create([
            'content' => $request->content,
            'user_id' => Auth::id(),
            'event_id' => $event->id,
        ]);

        // 2. Notificar o Owner 
        if (Auth::id() !== $event->creator_id) {
            NotificationService::send(
                userId: $event->creator_id,
                type: 'comment',
                message: Auth::user()->name . " comentou no teu evento '{$event->title}'",
                relatedEntityId: $comment->id,
                priority: 'low'
            );
        }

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

    public function destroyAdmin($id)
    {
        $comment = Comment::findOrFail($id);

        $comment->delete();

        return back()->with('success', 'Comentário eliminado com sucesso.');
    }
}