<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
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
                                ->first();

        if ($existingReport) {
            return back()->with('error', 'Já reportaste este evento anteriormente.');
        }

        // 4. Criar o Report
        Report::create([
            'event_id' => $event->id,
            'reporter_user_id' => Auth::id(),
            'reason' => $validated['reason'],
            'details' => $validated['details'],
            'status' => 'pending', 
        ]);

        return back()->with('success', 'A tua denúncia foi enviada e será analisada.');
    }
}