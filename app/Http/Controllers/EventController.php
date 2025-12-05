<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use App\Models\Comment;
use App\Models\Category;
use \App\Models\User;
use \App\Models\Invitation;
use App\Services\NotificationService;
use App\Models\Ticket;
use Illuminate\Support\Str;
class EventController extends Controller
{
    /**
     * @param  int  $id 
     * @return View
     */
    public function show($id): View
    {
        $event = Event::with(['attendees', 'categories', 'creator'])->findOrFail($id);

        $user = auth()->user();

        $isOwner = $user && $event->creator_id === $user->id;

        $isParticipant = $user
            ? $event->attendees->contains($user->id)
            : false;

        $openPolls = $event->polls()->where('is_open', true)->with('options')->get();

        $closedPolls = $event->polls()->where('is_open', false)->with('options.votes')->get();


        return view('pages.event', compact('event', 'isOwner', 'isParticipant', 'openPolls', 'closedPolls'));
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
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:100',
            'visibility' => 'required|in:public,private',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:category,id',
        ]);

        $validated['requires_approval'] = $request->boolean('requires_approval');
        $validated['creator_id'] = Auth::id();

        // Cria o evento
        $event = Event::create($validated);

        // Associa categorias
        $event->categories()->attach($validated['categories']);

        // O criador é automaticamente membro confirmado
        $event->attendees()->attach(Auth::id(), [
            'status' => 'confirmed',
            'joined_at' => now()
        ]);

        return redirect()->route('events.show', $event->id)
            ->with('success', 'Evento criado com sucesso!');
    }

    public function myEvents(): View
    {
        $user = Auth::user();
        $userId = $user->id;

        // 1. Eventos criados
        $createdEvents = $user->createdEvents()
            ->orderBy('start_date', 'asc')
            ->get();

        // 2. Eventos participados
        $attendedEvents = $user->attendedEvents()
            ->orderBy('start_date', 'asc')
            ->get();

        // 3. Convites pendentes
        $invitedEvents = Invitation::where('receiver_id', Auth::id())->where('status', 'pending')
            ->with('event')
            ->get();

        // 4. Tickets
        $tickets = Ticket::with(['event', 'transaction'])
            ->where('user_id', $userId)
            ->orderBy('purchase_date', 'desc')
            ->get();

        return view('pages.my_events', [
            'createdEvents' => $createdEvents,
            'attendedEvents' => $attendedEvents,
            'invitedEvents' => $invitedEvents,
            'tickets' => $tickets
        ]);
    }

    /**
     * Lista os eventos 
     */
    public function index(Request $request): View
    {
        // Inputs
        $searchQuery = $request->input('query');
        $categoryFilter = $request->input('category');
        $priceFilter = $request->input('price');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $dateFilter = $request->input('date');

        // Query Base
        $query = Event::where('visibility', 'public')
            ->whereIn('status', ['scheduled', 'ongoing']);

        // 1. Pesquisa Full-Text
        if ($searchQuery) {
            $query->search($searchQuery);
        } else {
            $query->orderBy('start_date', 'asc');
        }

        // 2. Filtro de Categoria
        if ($categoryFilter) {
            $query->whereHas('categories', function ($q) use ($categoryFilter) {
                $q->where('id', $categoryFilter);
            });
        }

        // 3. Filtro de Preço
        if ($priceFilter) {
            if ($priceFilter === 'free') {
                $query->where('price', 0);
            } elseif ($priceFilter === 'paid') {
                $query->where('price', '>', 0);
                if ($minPrice)
                    $query->where('price', '>=', $minPrice);
                if ($maxPrice)
                    $query->where('price', '<=', $maxPrice);
            }
        }

        // 4. Filtro de Data
        if ($dateFilter) {
            try {
                // Filtra exatamente por dia
                $query->whereDate('start_date', $dateFilter);
            } catch (\Exception $e) {
                // Ignora se a data for inválida
            }
        }

        $events = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('pages.events_list', compact(
            'events',
            'categories',
            'searchQuery',
            'categoryFilter',
            'priceFilter',
            'dateFilter',
            'minPrice',
            'maxPrice'
        ));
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

        // 1. VERIFICAR SE JÁ ESTÁ INSCRITO
        if ($event->attendees()->where('user_id', $user->id)->exists()) {
            return back()->with('info', 'Já tens uma candidatura ou inscrição neste evento.');
        }

        // 2. VERIFICAR CAPACIDADE
        $confirmedCount = $event->attendees()
            ->wherePivotIn('status', ['confirmed', 'awaiting_payment'])
            ->count();

        if ($event->capacity !== null && $confirmedCount >= $event->capacity) {
            return back()->with('error', 'O evento está esgotado.');
        }

        // --- LÓGICA DE ESTADOS  ---

        $status = 'confirmed';
        $message = 'Inscrição confirmada! Bem-vindo ao evento.';
        $redirectRoute = null;
        $shouldNotifyOwner = false;

        // PRIORIDADE 1: Evento Restrito 
        if ($event->requires_approval) {
            $status = 'pending';
            $message = 'Candidatura enviada! Aguarda aprovação do organizador.';
            $shouldNotifyOwner = true;

            // PRIORIDADE 2: Evento Pago e Irrestrito
        } elseif ($event->price > 0) {
            $status = 'awaiting_payment';
            $message = 'A redirecionar para pagamento...';
            $redirectRoute = 'checkout';
        }

        // 3. GRAVAR NA BASE DE DADOS
        $event->attendees()->attach($user->id, [
            'status' => $status,
            'joined_at' => now()
        ]);

        // 4. NOTIFICAR OWNER 
        if ($shouldNotifyOwner) {
            try {
                NotificationService::send(
                    userId: $event->creator_id,
                    type: 'event_approval_request',
                    message: "{$user->name} pediu para entrar em '{$event->title}'.",
                    relatedEntityId: $event->id,
                    priority: 'medium'
                );
            } catch (\Exception $e) {
            }
        }

        // 5. REDIRECIONAR
        if ($redirectRoute === 'checkout') {
            return redirect()->route('events.checkout', $event->id)
                ->with('success', 'Lugar reservado temporariamente. Conclui o pagamento.');
        }

        return back()->with('success', $message);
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
            'requires_approval' => 'nullable|boolean',
        ]);

        $currentConfirmed = $event->attendees()
            ->wherePivot('status', 'confirmed')
            ->count();

        if ($validated['capacity'] < $currentConfirmed) {
            return back()
                ->withInput()
                ->withErrors([
                    'capacity' => "A capacidade não pode ser inferior ao número atual de participantes confirmados ($currentConfirmed)."
                ]);
        }

        $validated['requires_approval'] = $request->boolean('requires_approval');

        // Atualizar 
        $event->update($validated);
        $event->categories()->sync($validated['categories']);

        // --- NOTIFICAÇÃO ---
        $attendees = $event->attendees()
            ->wherePivot('status', 'confirmed')
            ->get();

        foreach ($attendees as $attendee) {
            if ($attendee->id !== Auth::id()) {
                try {
                    NotificationService::send(
                        userId: $attendee->id,
                        type: 'event_edited',
                        message: "O evento '{$event->title}' sofreu alterações.",
                        relatedEntityId: $event->id,
                        priority: 'medium'
                    );
                } catch (\Exception $e) {
                }
            }
        }

        return redirect()->route('events.show', $event->id)
            ->with('success', 'Evento atualizado com sucesso!');
    }

   public function addUser(Request $request, $id): RedirectResponse
    {
        $event = Event::findOrFail($id);

        Gate::authorize('update', $event);

        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        if ($event->attendees()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Este utilizador já está inscrito no evento.');
        }

        // 1. Adicionar participante
        $event->attendees()->attach($user->id, [
            'status' => 'confirmed',
            'joined_at' => now()
        ]);

        // 2. Criar Bilhete
        try {
            $ticket = new Ticket();
            $ticket->event_id = $event->id;
            $ticket->user_id = $user->id;
            $ticket->status = 'valid'; 
            $ticket->save();
        } catch (\Exception $e) {
            $event->attendees()->detach($user->id);
            return back()->with('error', 'Erro crítico ao criar bilhete: ' . $e->getMessage());
        }

        // 3. Notificar 
        NotificationService::send(
            userId: $user->id,
            type: 'ticket_gift', 
            message: "Foste adicionado ao evento '{$event->title}' e recebeste um bilhete de oferta!",
            relatedEntityId: $event->id,
            priority: 'high'
        );

        return back()->with('success', "Utilizador {$user->name} adicionado com bilhete!");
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

        // 1. VERIFICAÇÃO DE CAPACIDADE
        $currentConfirmed = $event->attendees()
            ->wherePivot('status', 'confirmed')
            ->count();

        $isAlreadyConfirmed = $event->attendees()
            ->where('user_id', $userId)
            ->wherePivot('status', 'confirmed')
            ->exists();

        if (!$isAlreadyConfirmed && $currentConfirmed >= $event->capacity) {
            $message = 'O evento já atingiu a capacidade máxima de participantes confirmados!';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return back()->with('error', $message);
        }

        // 2. DEFINIR NOVO ESTADO
        $isPaidEvent = $event->price > 0;
        $newStatus = $isPaidEvent ? 'awaiting_payment' : 'confirmed';

        // 3. ATUALIZAR NA BASE DE DADOS
        try {
            $rowsAffected = $event->attendees()
                ->wherePivot('status', '!=', $newStatus)
                ->wherePivot('status', '!=', 'confirmed')
                ->updateExistingPivot($userId, ['status' => $newStatus]);

            if ($rowsAffected > 0) {

                // 4. NOTIFICAÇÃO
                if ($isPaidEvent) {
                    $notifMessage = "A tua candidatura para '{$event->title}' foi aceite! Realiza o pagamento para obteres o teu bilhete.";
                } else {
                    $notifMessage = "Parabéns! Foste aceite no evento '{$event->title}'.";
                }

                NotificationService::send(
                    userId: $userId,
                    type: 'event_update_accepted',
                    message: $notifMessage,
                    relatedEntityId: $event->id,
                    priority: 'high'
                );
            }

        } catch (\Exception $e) {
            $message = 'Erro ao processar a aceitação.';
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return back()->with('error', $message);
        }

        // 5. RESPOSTA FINAL
        $successMessage = $isPaidEvent
            ? 'Candidato aceite! O utilizador deve agora realizar o pagamento.'
            : 'Participante aceite e confirmado no evento!';

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $successMessage]);
        }

        return back()->with('success', $successMessage);
    }

    public function rejectRequest(Request $request, $eventId, $userId)
    {
        $event = Event::findOrFail($eventId);
        Gate::authorize('manage', $event);

        $rowsDeleted = $event->attendees()
            ->newPivotStatement()
            ->where('event_id', $eventId)
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->delete();

        if ($rowsDeleted > 0) {
            NotificationService::send(
                userId: $userId,
                type: 'event_update_rejected',
                message: "O teu pedido para entrar no evento '{$event->title}' foi recusado.",
                relatedEntityId: $event->id,
                priority: 'medium'
            );
        }
        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Pedido rejeitado ou inexistente.']);
        }

        return back()->with('success', 'Candidatura rejeitada.');
    }

    public function inviteUser(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);
        $sender = Auth::user();

        // Validações de permissão
        $isOwner = $sender->id === $event->creator_id;
        $isConfirmedParticipant = $event->attendees()
            ->where('user_id', $sender->id)
            ->where('status', 'confirmed')
            ->exists();

        if (!$isOwner && !$isConfirmedParticipant) {
            return back()->with('error', 'Não tens permissão para enviar convites.');
        }

        $receiver = User::where('email', $request->email)->first();

        // Validações do destinatário
        if (!$receiver) {
            return back()->with('error', 'O utilizador não existe.');
        }

        if ($receiver->id === $sender->id) {
            return back()->with('error', 'Não podes convidar-te a ti próprio.');
        }

        if ($event->attendees->contains($receiver->id)) {
            return back()->with('error', 'Esse utilizador já faz parte do evento.');
        }

        $alreadyInvited = Invitation::where('receiver_id', $receiver->id)
            ->where('event_id', $eventId)
            ->where('status', 'pending')
            ->exists();

        if ($alreadyInvited) {
            return back()->with('error', 'Esse utilizador já foi convidado.');
        }

        // 1. Criar o convite e guardar na variável $invitation
        $invitation = Invitation::create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'event_id' => $eventId,
            'status' => 'pending',
        ]);

        // 2. Disparar a Notificação
        NotificationService::send(
            userId: $receiver->id,
            type: 'invitation',
            message: $sender->name . " convidou-te para o evento '{$event->title}'",
            relatedEntityId: $invitation->id,
            priority: 'high'
        );

        return back()->with('success', 'Convite enviado com sucesso!');
    }

    public function searchApi(Request $request)
    {
        $query = $request->input('query');

        if (!$query || strlen($query) < 2) {
            return response()->json([]);
        }


        $events = Event::search($query)
            ->where('visibility', 'public')
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->take(8)
            ->get();

        return response()->json($events);
    }
}