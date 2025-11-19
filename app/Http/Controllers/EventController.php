<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event; 
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Comment;

class EventController extends Controller
{
    /**
     * @param  int  $id 
     * @return View
     */
    public function show($id): View
    {
        // 1. Procurar o evento pelo ID.
        $event = Event::findOrFail($id);

        // 2. (A implementar futuramente - policies, BRs)

        // 3. Devolver a View com os dados do evento.
        return view('pages.event', compact('event'));
    }

    /**
     * Mostra o formulário para criar um novo evento.
     */
    public function create(): View
    {
        // 1. Verificar se o utilizador PODE criar
        Gate::authorize('create', Event::class);

        // 2. Apenas mostrar a view
        return view('pages.event_create');
    }

    /**
     * Guarda um novo evento na base de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Verificar se o utilizador PODE criar
        Gate::authorize('create', Event::class);

        // 2. Validar os dados do formulário
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:100',
            'visibility' => 'required|in:public,private',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        // 3. Criar o evento na BD
        $event = Event::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'location' => $validated['location'],
            'visibility' => $validated['visibility'],
            'capacity' => $validated['capacity'],
            'price' => $validated['price'],
            'creator_id' => Auth::id(), 
            'status' => 'scheduled', 
        ]);

        // 4. Redirecionar para a página do evento criado
        return redirect()->route('events.show', ['id' => $event->id])
                         ->with('success', 'Evento criado com sucesso!');
    }

    /**
     * Elimina um evento (apenas para admins)
     */
    public function destroy($id): RedirectResponse
    {
        $event = Event::findOrFail($id);
        // 1. Pede uma verificação para confirmar a ação (talvez mais tarde tem de se colocar a passe do user)
        Gate::authorize('delete', $event);

        $event->delete();

        return redirect()->route('home')->with('success', 'Evento eliminado com sucesso!');
    }

    /**
     * Armazena um novo comentário para o evento.
     */
    public function storeComment(Request $request, $id): RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                            ->with('error', 'Precisa estar autenticado para comentar.');
        }

        $event = Event::findOrFail($id);

        // Verifica se o utilizador é um participante do evento
        $isConfirmedAttendee = $event->attendees()
            ->where('user_id', Auth::id())
            ->wherePivot('status', 'confirmed')
            ->exists();

        if (!$isConfirmedAttendee) {
            return redirect()->route('events.show', ['id' => $event->id])
                            ->with('error', 'Apenas participantes confirmados podem comentar neste evento.');
        }

        // Validar o comentário
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        // Criar o comentário
        Comment::create([
            'content' => $validated['content'],
            'user_id' => Auth::id(),
            'event_id' => $event->id,
        ]);

        return redirect()->route('events.show', ['id' => $event->id])
                        ->with('success', 'Comentário adicionado com sucesso!');
    }
}