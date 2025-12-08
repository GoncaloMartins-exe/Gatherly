<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Services\NotificationService;
use Illuminate\Support\Str;

class CommentController extends Controller
{
    use AuthorizesRequests;

    public function vote(Request $request, $commentId)
    {
        // 1. Verificações Iniciais
        if (!Auth::check()) {
            return response()->json(['error' => 'Login necessário'], 401);
        }

        $comment = Comment::findOrFail($commentId);

        if ($comment->event && $comment->event->status === 'cancelled') {
            return response()->json(['error' => 'Evento cancelado'], 403);
        }

        $request->validate(['type' => 'required|in:up,down']);

        // 2. Lógica de Voto
        $isUpvote = $request->input('type') === 'up';
        $user = Auth::user();

        $existingVote = $comment->votes()->where('user_id', $user->id)->first();
        $action = '';

        if ($existingVote) {
            if ($existingVote->is_upvote === $isUpvote) {
                // Remover voto
                $existingVote->delete();
                $action = 'removed';
            } else {
                // Mudar voto (ex: de like para dislike)
                $existingVote->update(['is_upvote' => $isUpvote]);
                $action = 'changed';
            }
        } else {
            // Criar novo voto
            $comment->votes()->create([
                'user_id' => $user->id,
                'is_upvote' => $isUpvote
            ]);
            $action = 'created';
        }

        // 3. Notificação (NOVO BLOCO)
        if (($action === 'created' || $action === 'changed') && $comment->user_id !== $user->id) {
            
            $verb = $isUpvote ? 'gostou do' : 'não gostou do';
            $preview = Str::limit($comment->content, 20); 

            try {
                NotificationService::send(
                    userId: $comment->user_id,
                    type: 'comment_vote',
                    message: "{$user->name} {$verb} teu comentário: \"{$preview}\"",
                    relatedEntityId: $comment->id, 
                    priority: 'low'
                );
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Erro ao enviar notificação de voto: ' . $e->getMessage());
            }
        }

        // 4. Resposta JSON
        return response()->json([
            'success' => true,
            'action' => $action,
            'type' => $isUpvote ? 'up' : 'down',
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
            'content' => $request->input('content'),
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
            'content' => $request->input('content'),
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