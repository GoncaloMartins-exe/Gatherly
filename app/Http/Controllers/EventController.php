<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Models\Comment;
use App\Models\Category;
use \App\Models\User;
use \App\Models\Invitation;
use App\Services\NotificationService;
use App\Models\Ticket;

class EventController extends Controller
{
    /**
     * @param  int  $id 
     * @return View
     */
    public function show($id): View
    {
        $event = Event::with(['attendees', 'categories', 'creator', 'invitations'])->findOrFail($id);
        Gate::authorize('view', $event);

        $user = auth()->user();
        $isOwner = $event->isOwner($user); 
        $isParticipant = $user ? $event->attendees->contains($user->id) : false;

        $unreadCount = $event->countUnreadMessagesFor($user);

        $openPolls = $event->polls()->where('is_open', true)->with('options')->get();
        $closedPolls = $event->polls()->where('is_open', false)->with('options.votes')->get();

        return view('pages.event', compact('event', 'isOwner', 'isParticipant', 'openPolls', 'closedPolls', 'unreadCount'));
    }

    /**
     * Mostra o formulário para criar um novo evento.
     */
    public function create(): View
    {
        Gate::authorize('create', Event::class);
        $categories = Category::orderBy('name')->get();
        return view('pages.event_create', compact('categories'));
    }

    /**
     * Guarda um novo evento na base de dados.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Event::class);

        // validação
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:100',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'visibility' => 'required|in:public,private',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:category,id',
            'requires_approval' => 'sometimes|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $event = Event::createEvent(
            collect($validated)->except(['image', 'categories'])->toArray(),
            Auth::id(),
            $validated['categories'],
            $request->file('image')
        );

        return redirect()->route('events.show', ['id' => $event->id])
            ->with('success', 'Evento criado com sucesso!');
    }

    //Cancela um evento 
    public function cancel($id): RedirectResponse
    {
        $event = Event::findOrFail($id);
        Gate::authorize('cancel', $event);

        $event->cancelEvent();

        return back()->with('success', 'Evento cancelado e participantes notificados.');
    }

    //Eventos para a página meus eventos
    public function myEvents(): View
    {
        $user = Auth::user();
        
        $createdEvents = $user->createdEvents()->orderBy('start_date', 'asc')->get();
        $attendedEvents = $user->attendedEvents()->orderBy('start_date', 'asc')->get();
        $invitedEvents = Invitation::where('receiver_id', Auth::id())->where('status', 'pending')->with('event')->get();
        $tickets = Ticket::with(['event', 'transaction'])->where('user_id', $user->id)->orderBy('purchase_date', 'desc')->get();

        return view('pages.my_events', compact('createdEvents', 'attendedEvents', 'invitedEvents', 'tickets'));
    }

    /**
     * Lista os eventos 
     */
    public function index(Request $request): View
    {
        // 1. Capturar Inputs
        $searchQuery = $request->input('query');
        $categoryFilter = $request->input('category');
        $locationQuery = $request->input('location');
        $priceFilter = $request->input('price');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $dateFilter = $request->input('date');
        $sortOption = $request->input('sort', 'date_asc');
        $statusFilter = $request->input('status', 'all');

        // 2. Query Base
        $query = Event::where('visibility', 'public');

        if ($statusFilter === 'cancelled') {
            $query->where('status', 'cancelled');
        } elseif ($statusFilter === 'active') {
            $query->whereIn('status', ['scheduled', 'ongoing']);
        } else {
            $query->whereIn('status', ['scheduled', 'ongoing', 'cancelled']);
        }

        // 3. Aplicar Scopes
        if ($searchQuery) $query->search($searchQuery);
        $query->filterByLocation($locationQuery);
        $query->filterByPrice($priceFilter, $minPrice, $maxPrice);

        if ($categoryFilter) {
            $query->whereHas('categories', fn($q) => $q->where('id', $categoryFilter));
        }

        if ($dateFilter) {
            try { $query->whereDate('start_date', $dateFilter); } catch (\Exception $e) {}
        }

        if (!$searchQuery || $request->has('sort')) {
            $query->sortBy($sortOption);
        }

        $events = $query->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        // 4. Retornar View 
        return view('pages.events_list', compact(
            'events',
            'categories',
            'searchQuery',
            'locationQuery',
            'categoryFilter',
            'priceFilter',
            'minPrice',
            'maxPrice',
            'dateFilter',
            'sortOption',
            'statusFilter'
        ));
    }
    /**
     * Elimina um evento
     */
    public function destroy($id): RedirectResponse
    {
        $event = Event::findOrFail($id);
        Gate::authorize('delete', $event);

        if ($event->tickets()->exists()) {
            return back()->with('error', 'Não é possível eliminar um evento que já tem bilhetes vendidos. Por favor, cancela o evento.');
        }

        if ($event->image_path && Storage::disk('public')->exists($event->image_path)) {
            Storage::disk('public')->delete($event->image_path);
        }

        $event->delete();
        return redirect()->route('home')->with('success', 'Evento eliminado permanentemente.');
    }

    /**
     * Permite um utilizador juntar-se a um evento.
     */
    public function join($id): RedirectResponse
    {
        $event = Event::findOrFail($id);
        
        $result = $event->attemptJoin(Auth::user());

        if ($result['status'] === 'redirect_checkout') {
            return redirect()->route('events.checkout', $id);
        }

        $type = ($result['status'] === 'success') ? 'success' : (($result['status'] === 'info') ? 'info' : 'error');
        return back()->with($type, $result['msg']);
    }
    /**
     * Permite a um utilizador sair de um evento.
     */
    public function leave($id): RedirectResponse
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        if ($event->isOwner($user)) {
            return back()->with('error', 'Como organizador, não podes sair do evento.');
        }
        $event->attendees()->detach($user->id);
        return back()->with('success', 'Saíste do evento.');
    }

    /**
     * Armazena um novo comentário para o evento.
     */
    public function storeComment(Request $request, $id): RedirectResponse
    {
        if (!Auth::check()) return redirect()->route('login')->with('error', 'Precisa estar autenticado.');

        $event = Event::findOrFail($id);

        if ($event->status === 'cancelled') {
            return back()->with('error', 'Não é possível comentar num evento cancelado.');
        }

        $isConfirmed = $event->attendees()->where('user_id', Auth::id())->wherePivot('status', 'confirmed')->exists();
        if (!$isConfirmed && !$event->isOwner(Auth::user()) && !Auth::user()->isAdmin()) {
            return redirect()->route('events.show', ['id' => $event->id])->with('error', 'Apenas participantes confirmados podem comentar.');
        }

        $validated = $request->validate(['content' => 'required|string|max:1000']);

        Comment::create([
            'content' => $validated['content'],
            'user_id' => Auth::id(),
            'event_id' => $event->id,
        ]);

        return redirect()->route('events.show', ['id' => $event->id])->with('success', 'Comentário adicionado!');
    }

    public function edit($id): View
    {
        $event = Event::findOrFail($id);
        Gate::authorize('update', $event);
        $categories = Category::orderBy('name')->get();
        return view('pages.edit_event', compact('event', 'categories'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $event = Event::findOrFail($id);
        Gate::authorize('update', $event);

        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'location' => 'required|string|max:100',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'visibility' => 'required|in:public,private',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:category,id',
            'requires_approval' => 'sometimes|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Validação de Capacidade
        $currentConfirmed = $event->attendees()->wherePivot('status', 'confirmed')->count();
        if ($validated['capacity'] < $currentConfirmed) {
            return back()->withInput()->withErrors([
                'capacity' => "A capacidade não pode ser inferior ao número atual de participantes confirmados ($currentConfirmed)."
            ]);
        }

        $event->updateEvent(
            collect($validated)->except(['image', 'categories'])->toArray(),
            $validated['categories'],
            $request->file('image')
        );

        return redirect()->route('events.show', $event->id)->with('success', 'Evento atualizado com sucesso!');
    }

    public function addUser(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        if (in_array($event->status, ['finished', 'cancelled'])) {
            return back()->with('error', 'Não é possível adicionar participantes a um evento terminado ou cancelado.');
        }

        Gate::authorize('update', $event);
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->input('email'))->first();
        if (!$user) return back()->with('error', 'O utilizador com este email não existe.');

        $result = $event->manualAddUser($user);

        $type = ($result['status'] === 'success') ? 'success' : 'error';
        return back()->with($type, $result['msg']);
    }
    /**
     * Remove um participante do evento
     */
    public function removeAttendee(Request $request, $eventId, $userId)
    {
        $event = Event::findOrFail($eventId);
        Gate::authorize('removeAttendee', $event);

        if ($userId == $event->creator_id) {
            if ($request->wantsJson()) return response()->json(['message' => 'Não te podes remover a ti próprio.'], 422);
            return back()->with('error', 'Não te podes remover a ti próprio.');
        }

        $event->attendees()->detach($userId);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Participante removido.', 'new_count' => $event->attendees()->count()]);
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

        // 1. Verificar se o utilizador já está confirmado
        $isAlreadyAccepted = $event->attendees()
            ->where('user_id', $userId)
            ->wherePivotIn('status', ['confirmed', 'awaiting_payment'])
            ->exists();

        if ($isAlreadyAccepted) {
            $msg = 'Este utilizador já foi aceite anteriormente.';
            if ($request->wantsJson())
                return response()->json(['success' => true, 'message' => $msg]);
            return back()->with('info', $msg);
        }

        // 2. Verificar Capacidade REAL
        $confirmedCount = $event->attendees()->wherePivot('status', 'confirmed')->count();
        if ($confirmedCount >= $event->capacity) {
            return back()->with('error', 'O evento já atingiu a capacidade máxima de participantes confirmados!');
        }

        // Verificar se tem bilhete
        $hasValidTicket = $event->hasValidTicket($userId);
        $isPaidEvent = $event->price > 0;

        // DECISÃO DE ESTADO
        if ($isPaidEvent && !$hasValidTicket) {
            $newStatus = 'awaiting_payment';
            $notifMsg = "A tua candidatura para '{$event->title}' foi aceite! Tens de realizar o pagamento para garantir o lugar.";
        } else {
            $newStatus = 'confirmed';
            $notifMsg = "Parabéns! A tua entrada no evento '{$event->title}' foi confirmada.";
        }

        try {
            // 4. Atualizar na Base de Dados
            $rowsAffected = $event->attendees()
                ->wherePivot('status', '!=', $newStatus)
                ->updateExistingPivot($userId, ['status' => $newStatus]);

            // 5. Enviar notificação
            if ($rowsAffected > 0) {
                NotificationService::send(
                    userId: $userId,
                    type: 'event_update_accepted',
                    message: $notifMsg,
                    relatedEntityId: $event->id,
                    priority: 'high'
                );
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao processar a aceitação.');
        }

        // Feedback Owner
        $feedback = ($newStatus === 'awaiting_payment')
            ? 'Candidato aceite. O utilizador foi notificado para proceder ao pagamento.'
            : 'Participante confirmado no evento.';

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $feedback]);
        }

        return back()->with('success', $feedback);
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

        if ($event->status === 'finished' || $event->status === 'cancelled') {
            return back()->with('error', 'Não é possível convidar pessoas para um evento terminado ou cancelado.');
        }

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

        if ($receiver->isAdmin()) {
            return back()->with('error', 'Não é possível convidar administradores para eventos.');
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

        // 1. Criar o convite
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
            ->whereIn('status', ['scheduled', 'ongoing', 'cancelled'])
            ->take(8)
            ->get();

        return response()->json($events);
    }
}