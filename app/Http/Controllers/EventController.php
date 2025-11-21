<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event; 
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Comment;
use App\Models\Category;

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
        $event = Event::with(['attendees', 'categories'])->findOrFail($id);
        // 3. Devolver a View com os dados do evento.
        return view('pages.event', compact('event'));
    }

    /**
     * Mostra o formulário para criar um novo evento.
     */
    public function create(): View
    {
        Gate::authorize('create', Event::class);

        // Categorias
        $categories = Category::orderBy('name')->get(); 

        // Enviar para a View 
        return view('pages.event_create', compact('categories'));
    }

    /**
     * Guarda um novo evento na base de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Event::class);

        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:100',
            'visibility' => 'required|in:public,private',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array|min:1', 
            'categories.*' => 'exists:category,id', 
        ]);

        // 1. Criar o Evento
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

        // 2. Associar Categorias
        $event->categories()->attach($validated['categories']);

        return redirect()->route('events.show', ['id' => $event->id])
                         ->with('success', 'Evento criado com sucesso!');
    }

    public function myEvents(): View
    {
        $user = Auth::user();

        // 1. Eventos criados
        $createdEvents = $user->createdEvents()
                              ->orderBy('start_date', 'asc')
                              ->get();

        // 2. Eventos participados
        $attendedEvents = $user->attendedEvents()
                               ->orderBy('start_date', 'asc')
                               ->get();

        return view('pages.my_events', ['createdEvents' => $createdEvents, 'attendedEvents' => $attendedEvents]);
    }

    /**
     * Lista todos os eventos públicos
     */
    public function index(): View
    {
        $events = Event::where('visibility', 'public')
                     ->whereIn('status', ['scheduled', 'ongoing'])
                     ->orderBy('start_date', 'asc')
                     ->paginate(9);

        return view('pages.events_list', compact('events'));
    }

    /**
     * Elimina um evento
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
     * Permite um utilizador juntar-se a um evento.
     */
    public function join($id): RedirectResponse
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        if (!$event->attendees()->where('user_id', $user->id)->exists()) {
            $event->attendees()->attach($user->id, ['status' => 'pending']);
            
            return back()->with('success', 'Candidatura enviada! Aguarda aprovação do organizador.');
        }

        return back()->with('info', 'Já te candidataste a este evento.');
    }

    /**
     * Permite a um utilizador sair de um evento.
     */
    public function leave($id): RedirectResponse
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        // Remove o utilizador da tabela 'userevent'
        $event->attendees()->detach($user->id);

        return back()->with('success', 'Saíste do evento.');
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

    public function edit($id): View
    {
        $event = Event::findOrFail($id);

        // Autorização: Verifica se o user tem permissão para 'update'
        Gate::authorize('update', $event);

        $categories = Category::orderBy('name')->get();

        return view('pages.edit_event', compact('event', 'categories'));

    }

    public function update(Request $request, $id): RedirectResponse
    {
        $event = Event::findOrFail($id);

        // Autorização
        Gate::authorize('update', $event);

        // Validação 
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:100',
            'visibility' => 'required|in:public,private',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array|min:1', 
            'categories.*' => 'exists:category,id',
        ]);

        // Atualizar
        $event->update($validated);

        $event->categories()->sync($validated['categories']);

        return redirect()->route('events.show', $event->id)
                         ->with('success', 'Evento atualizado com sucesso!');
    }

    /**
     * Remove um participante do evento
     */
    public function removeAttendee(Request $request, $eventId, $userId)
    {
        $event = Event::findOrFail($eventId);
        
        // Autorização
        Gate::authorize('removeAttendee', $event);

        if ($userId == $event->creator_id) {
            // Resposta JSON para erro
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Não te podes remover a ti próprio.'], 422);
            }
            return back()->with('error', 'Não te podes remover a ti próprio.');
        }

        $event->attendees()->detach($userId);

        // Resposta JSON para sucesso (AJAX)
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Participante removido.',
                'new_count' => $event->attendees()->count()
            ]);
        }

        return back()->with('success', 'Participante removido com sucesso.');
    }

    /**
     * Aceitar a candidatura de um utilizador.
     */
    public function acceptRequest(Request $request, $eventId, $userId)
    {
        $event = Event::findOrFail($eventId);
        Gate::authorize('manage', $event);

        // 1. VERIFICAÇÃO  DE CAPACIDADE
        $currentConfirmed = $event->attendees()
                                  ->wherePivot('status', 'confirmed')
                                  ->count();

        if ($currentConfirmed >= $event->capacity) {
            $message = 'O evento já atingiu a capacidade máxima!';

            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return back()->with('error', $message);
        }

        // 2. Tentar atualiza
        try {
            $event->attendees()->updateExistingPivot($userId, ['status' => 'confirmed']);
        } catch (\Exception $e) {
            $message = 'Erro: Capacidade esgotad.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return back()->with('error', $message);
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Participante aceite!']);
        }

        return back()->with('success', 'Participante aceite no evento!');
    }

    public function rejectRequest(Request $request, $eventId, $userId)
    {
        $event = Event::findOrFail($eventId);
        Gate::authorize('manage', $event);

        $event->attendees()->detach($userId);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Rejeitado']);
        }

        return back()->with('success', 'Candidatura rejeitada.');
    }
}