<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Report;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    // Reportar o EVENTO
    public function store(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        // 1. Verificar autorização
        if (!Gate::allows('create', [Report::class, $event])) {
            abort(403, 'Não podes reportar o teu próprio evento.');
        }

        // 2. Validar dados
        $validated = $request->validate([
            'reason' => 'required|in:spam,fraud,inappropriate,misleading,other',
            'details' => 'nullable|string|max:1000',
        ]);

        // 3. Verificar se já reportou este evento
        $existingReport = Report::where('event_id', $event->id)
                                ->where('reporter_user_id', Auth::id())
                                ->whereNull('comment_id')
                                ->first();

        if ($existingReport) {
            return back()->with('error', 'Já reportaste este evento anteriormente.');
        }

        // 4. Criar o Report do Evento
        Report::create([
            'event_id' => $event->id,
            'comment_id' => null,
            'reporter_user_id' => Auth::id(),
            'reason' => $validated['reason'],
            'details' => $validated['details'],
            'status' => 'pending', 
        ]);

        return back()->with('success', 'A tua denúncia foi enviada e será analisada.');
    }

    public function storeComment(Request $request, $commentId)
    {
        $comment = Comment::findOrFail($commentId);

        // 1. Validar
        $validated = $request->validate([
            'reason' => 'required|in:spam,fraud,inappropriate,misleading,other', 
            'details' => 'nullable|string|max:1000',
        ]);

        // 2. Verificar duplicados
        $existing = Report::where('comment_id', $comment->id)
                        ->where('reporter_user_id', Auth::id())
                        ->first();
        
        if ($existing) {
            return back()->with('error', 'Já reportaste este comentário.');
        }

        // 3. Criar Report
        Report::create([
            'event_id' => $comment->event_id,
            'comment_id' => $comment->id,
            'reporter_user_id' => Auth::id(),
            'reason' => $validated['reason'],
            'details' => $validated['details'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Comentário reportado com sucesso.');
    }
}