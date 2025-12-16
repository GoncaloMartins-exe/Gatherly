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

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('events', 'public');
        }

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
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'requires_approval' => $request->boolean('requires_approval'),
            'image_path' => $imagePath,
        ]);

        // 2. Associar Categorias
        $event->categories()->attach($validated['categories']);

        // 3. Adicionar o owner como participante automaticamente
        $event->attendees()->attach(Auth::id(), [
            'status' => 'confirmed',
            'joined_at' => now(),
        ]);

        return redirect()->route('events.show', ['id' => $event->id])
            ->with('success', 'Evento criado com sucesso!');
    }



    //Cancela um evento 
    public function cancel($id): RedirectResponse
    {
        $event = Event::findOrFail($id);

        Gate::authorize('cancel', $event);

        // 1. Notificar Participantes Confirmados ANTES de cancelar
        $confirmedAttendees = $event->attendees()
            ->wherePivot('status', 'confirmed')
            ->get();

        foreach ($confirmedAttendees as $attendee) {
            // Não notificar o próprio dono 
            if ($attendee->id !== Auth::id()) {
                NotificationService::send(
                    userId: $attendee->id,
                    type: 'event_cancelled',
                    message: "URGENTE: O evento '{$event->title}' foi cancelado pelo organizador.",
                    relatedEntityId: $event->id,
                    priority: 'high'
                );
            }
        }

        // 2. Atualizar Estado
        $event->update(['status' => 'cancelled']);

        $event->attendees()->wherePivot('status', 'pending')->detach();
        $event->invitations()->delete();

        return back()->with('success', 'Evento cancelado e participantes notificados.');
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
        // 1. Inputs
        $searchQuery = $request->input('query');
        $categoryFilter = $request->input('category');
        $locationQuery = $request->input('location');
        $priceFilter = $request->input('price');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $dateFilter = $request->input('date');
        $sortOption = $request->input('sort', 'date_asc');

        // Input de Estado
        $statusFilter = $request->input('status', 'all');

        // 2. Query Base (Apenas visibilidade pública inicialmente)
        $query = Event::where('visibility', 'public');

        // Lógica do Filtro de Estado
        if ($statusFilter === 'cancelled') {
            // Apenas cancelados
            $query->where('status', 'cancelled');
        } elseif ($statusFilter === 'active') {
            // Apenas ativos
            $query->whereIn('status', ['scheduled', 'ongoing']);
        } else {
            $query->whereIn('status', ['scheduled', 'ongoing', 'cancelled']);
        }

        // 3. Aplicar Restantes Filtros

        // Pesquisa Full-Text
        if ($searchQuery) {
            $query->search($searchQuery);
        }

        // Filtro de Localização
        $query->filterByLocation($locationQuery);

        // Filtro de Preço
        $query->filterByPrice($priceFilter, $minPrice, $maxPrice);

        // Filtro de Categoria
        if ($categoryFilter) {
            $query->whereHas('categories', function ($q) use ($categoryFilter) {
                $q->where('id', $categoryFilter);
            });
        }

        // Filtro de Data Específica
        if ($dateFilter) {
            try {
                $query->whereDate('start_date', $dateFilter);
            } catch (\Exception $e) {
            }
        }

        // 4. Aplicar Ordenação
        if (!$searchQuery || $request->has('sort')) {
            $query->sortBy($sortOption);
        }

        // 5. Paginação e Append dos Filtros
        $events = $query->paginate(9)->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('pages.events_list', compact(
            'events',
            'categories',
            'searchQuery',
            'locationQuery',
            'categoryFilter',
            'priceFilter',
            'dateFilter',
            'minPrice',
            'maxPrice',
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

        // REGRA FINANCEIRA: Se há bilhetes vendidos, PROIBIDO APAGAR.
        if ($event->tickets()->exists()) {
            return back()->with('error', 'Não é possível eliminar um evento que já tem bilhetes vendidos. Por favor, cancela o evento.');
        }

        // Se estiver limpo pode apagar.
        // O CASCADE da base de dados para limpar convites, ficheiros e comentários.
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
        $user = Auth::user();

        // 1. Verificar se já existe relação
        if ($event->attendees()->where('user_id', $user->id)->exists()) {
            return back()->with('info', 'Já tens uma candidatura ou inscrição neste evento.');
        }

        if ($event->status === 'finished' || $event->status === 'cancelled') {
            return back()->with('error', 'Este evento já terminou ou foi cancelado. Não são permitidas novas inscrições.');
        }

        if ($user->isAdmin()) {
            return back()->with('error', 'Administradores não podem inscrever-se em eventos.');
        }

        // 2. Verificar Capacidade
        $confirmedCount = $event->attendees()->wherePivot('status', 'confirmed')->count();
        if (!$event->requires_approval && $confirmedCount >= $event->capacity) {
            return back()->with('error', 'O evento está esgotado.');
        }

        $hasValidTicket = $event->hasValidTicket($user->id);

        // CASO 1: REQUER APROVAÇÃO
        if ($event->requires_approval) {
            $event->attendees()->attach($user->id, [
                'status' => 'pending',
                'joined_at' => now()
            ]);

            NotificationService::send(
                userId: $event->creator_id,
                type: 'event_update_request',
                message: $user->name . " candidatou-se ao evento '{$event->title}'" . ($hasValidTicket ? " (Já possui bilhete)" : ""),
                relatedEntityId: $event->id,
                priority: 'medium'
            );

            return back()->with('success', 'Candidatura enviada! Aguarda aprovação do organizador.');
        }

        // CASO 2: PAGO E SEM BILHETE 
        if ($event->price > 0 && !$hasValidTicket) {
            return redirect()->route('events.checkout', $id);
        }

        // CASO 3: ENTRADA DIRETA
        $event->attendees()->attach($user->id, [
            'status' => 'confirmed',
            'joined_at' => now()
        ]);

        // Notificar Owner
        if ($event->creator_id !== $user->id) {
            NotificationService::send(
                userId: $event->creator_id,
                type: 'participant_added',
                message: "O utilizador {$user->name} inscreveu-se no teu evento '{$event->title}'" . ($hasValidTicket ? " (Reentrada com bilhete)" : ""),
                relatedEntityId: $event->id,
                priority: 'medium'
            );
        }

        return back()->with('success', 'Inscrição confirmada! Bem-vindo ao evento.');
    }
    /**
     * Permite a um utilizador sair de um evento.
     */
    public function leave($id): RedirectResponse
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        if ($event->creator_id === $user->id) {
            return back()->with('error', 'Como organizador, não podes sair do evento.');
        }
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
            return redirect()->route('login')->with('error', 'Precisa estar autenticado.');
        }

        $event = Event::findOrFail($id);

        if ($event->status === 'cancelled') {
            return back()->with('error', 'Não é possível comentar num evento cancelado.');
        }

        $isConfirmedAttendee = $event->attendees()
            ->where('user_id', Auth::id())
            ->wherePivot('status', 'confirmed')
            ->exists();

        $canComment = $isConfirmedAttendee || $event->isOwner(Auth::user()) || Auth::user()->isAdmin();

        if (!$canComment) {
            return redirect()->route('events.show', ['id' => $event->id])
                ->with('error', 'Apenas participantes confirmados podem comentar.');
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

        // Autorização
        Gate::authorize('update', $event);

        // Validação 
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

        // Verificação de Capacidade vs Inscritos Atuais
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

        // --- TRATAMENTO DA IMAGEM ---
        $dataToUpdate = collect($validated)->except(['image', 'categories'])->toArray();

        if ($request->hasFile('image')) {
            // 1. Apagar imagem antiga se existir
            if ($event->image_path && Storage::disk('public')->exists($event->image_path)) {
                Storage::disk('public')->delete($event->image_path);
            }
            $dataToUpdate['image_path'] = $request->file('image')->store('events', 'public');
        }

        // Atualizar campos do evento
        $event->update($dataToUpdate);

        // Atualizar Categorias
        $event->categories()->sync($validated['categories']);

        // --- NOTIFICAÇÃO ---
        $attendees = $event->attendees()
            ->wherePivot('status', 'confirmed')
            ->get();

        foreach ($attendees as $attendee) {
            if ($attendee->id !== Auth::id()) {
                NotificationService::send(
                    userId: $attendee->id,
                    type: 'event_edited',
                    message: "O evento '{$event->title}' sofreu alterações.",
                    relatedEntityId: $event->id,
                    priority: 'medium'
                );
            }
        }

        return redirect()->route('events.show', $event->id)
            ->with('success', 'Evento atualizado com sucesso!');
    }

    public function addUser(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);

        if ($event->status === 'finished' || $event->status === 'cancelled') {
            return back()->with('error', 'Não é possível adicionar participantes a um evento terminado ou cancelado.');
        }

        Gate::authorize('update', $event);

        $request->validate([
            'email' => 'required|email'
        ]);

        // 1. Verificações de Capacidade e Existência
        $currentConfirmed = $event->attendees()
            ->wherePivot('status', 'confirmed')
            ->count();

        if ($currentConfirmed >= $event->capacity) {
            return back()->with('error', 'Não é possível adicionar: O evento já atingiu a capacidade máxima!');
        }

        $email = $request->input('email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'O utilizador com este email não existe.');
        }

        if ($event->attendees()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'O utilizador já pertence a este evento.');
        }

        // 2. Adicionar à lista de Participantes
        $event->attendees()->attach($user->id, [
            'status' => 'confirmed',
            'joined_at' => now(),
        ]);

        // 3. Gerar Bilhete 
        $messageSuffix = "";

        if ($event->price > 0) {
            Ticket::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
                'status' => 'valid',
                'purchase_date' => now(),
            ]);

            $messageSuffix = " Foi-te oferecido um bilhete para o evento.";
        }

        // 4. Notificação
        $notifType = ($event->price > 0) ? 'ticket_gift' : 'participant_added';

        NotificationService::send(
            userId: $user->id,
            type: $notifType,
            message: "Foste adicionado ao evento '{$event->title}' pelo organizador.{$messageSuffix}",
            relatedEntityId: $event->id,
            priority: 'medium'
        );

        return back()->with('success', 'Utilizador adicionado com sucesso!');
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