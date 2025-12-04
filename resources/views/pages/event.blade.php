@extends('layouts.app')

@section('title', $event->title . ' - Gatherly')

@section('content')

    {{-- Mensagem de Sucesso --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Mensagem de Erro --}}
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="row g-4">

        {{-- COLUNA ESQUERDA --}}
        <div class="col-lg-8">

            {{-- Título do Evento --}}
            <h2 class="mb-3">{{ $event->title }}</h2>

            {{-- CATEGORIAS --}}
            @if($event->categories->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach($event->categories as $category)
                        <span class="badge rounded-pill bg-white text-dark border shadow-sm px-3 py-2 fw-normal"
                            style="font-size: 0.85rem; letter-spacing: 0.5px;">
                            {{ $category->name }}
                        </span>
                    @endforeach
                </div>
            @endif

            {{-- Card da Descrição --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title">Descrição</h5>
                    <p class="card-text" style="white-space: pre-wrap;">{{ $event->description }}</p>
                </div>
            </div>

            @php
                $user = Auth::user();
                $canDeletePoll = $user && ($user->id === $event->creator_id || $user->roles->contains('name', 'admin'));
            @endphp

            {{-- Secção de Votações --}}
            @if($event->polls->isNotEmpty())
                <div class="card border-0 shadow-sm rounded-4 mb-5 overflow-hidden">
                    <div class="card-header bg-white p-4 border-bottom">
                        <h4 class="mb-0 fw-bold d-flex align-items-center gap-2">
                            <i class="bi bi-bar-chart-line"></i> Votações
                        </h4>
                    </div>

                    <div class="card-body p-0">
                        @foreach($event->polls->sortByDesc('is_open') as $poll)
                            @php
                                // Apenas lógica de dados
                                $userVoted = $poll->hasUserVoted(Auth::user());
                                $totalVotes = $poll->votes->count();
                            @endphp

                            <div class="p-4 border-bottom {{ !$poll->is_open ? 'bg-light' : '' }}">

                                {{-- Cabeçalho da Votação --}}
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="fw-bold mb-1 {{ !$poll->is_open ? 'text-muted' : '' }}">
                                            {{ $poll->content }}
                                        </h5>
                                        @if(!$poll->is_open)
                                            <span class="badge bg-secondary rounded-pill">Encerrada</span>
                                        @else
                                            <span class="badge bg-success rounded-pill">Aberta</span>
                                        @endif
                                        <small class="text-muted ms-2">{{ $totalVotes }} votos</small>
                                    </div>

                                    {{-- Ações de Gestão --}}
                                    @if(Auth::check() && (Auth::user()->can('view', $poll) || Auth::user()->can('update', $poll) || Auth::user()->can('delete', $poll)))
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light rounded-circle" type="button" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                                                {{-- Ver Estatísticas --}}
                                                @can('view', $poll)
                                                    <li>
                                                        <button class="dropdown-item" data-bs-toggle="modal"
                                                            data-bs-target="#pollStatsModal-{{ $poll->id }}">
                                                            <i class="bi bi-eye me-2"></i> Ver Detalhes
                                                        </button>
                                                    </li>
                                                @endcan

                                                {{-- Fechar Votação --}}
                                                @if($poll->is_open)
                                                    @can('update', $poll)
                                                        <li>
                                                            <form action="{{ route('poll.close', $poll->id) }}" method="POST">
                                                                @csrf @method('PATCH')
                                                                <button type="submit" class="dropdown-item text-warning"
                                                                    onclick="return confirm('Fechar esta votação?')">
                                                                    <i class="bi bi-lock me-2"></i> Fechar Votação
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endcan
                                                @endif

                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                {{-- Eliminar Votação --}}
                                                @can('delete', $poll)
                                                    <li>
                                                        <form action="{{ route('poll.destroy', $poll->id) }}" method="POST">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger"
                                                                onclick="return confirm('Apagar permanentemente?')">
                                                                <i class="bi bi-trash me-2"></i> Eliminar
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endcan
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                {{-- Corpo da Votação --}}
                                <div>
                                    {{-- CENÁRIO 1: Poll Aberta e User ainda não votou --}}
                                    @if($poll->is_open && !$userVoted && Auth::check() && !Auth::user()->can('view', $poll))
                                        <form action="{{ route('poll.vote', $poll->id) }}" method="POST">
                                            @csrf
                                            <div class="d-flex flex-column gap-3 mb-4">
                                                @foreach($poll->options as $option)
                                                    <div class="position-relative">
                                                        {{-- Input Escondido --}}
                                                        <input type="radio" class="poll-radio-input" name="option_id"
                                                            id="opt-{{ $option->id }}" value="{{ $option->id }}" required>

                                                        {{-- Label que age como o cartão visual --}}
                                                        <label
                                                            class="poll-option-label w-100 p-3 rounded-3 d-flex align-items-center justify-content-between"
                                                            for="opt-{{ $option->id }}">

                                                            {{-- Texto da Opção --}}
                                                            <span class="fw-medium fs-6">{{ $option->option_text }}</span>

                                                            {{-- Ícone de Check --}}
                                                            <i class="bi bi-check-circle-fill fs-5 poll-check-icon"></i>
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="submit" class="btn btn-dark btn-sm mt-3 px-4 rounded-pill">
                                                Votar
                                            </button>
                                        </form>

                                        {{-- CENÁRIO 2: Mostra Resultados (user votou, admin e owner) --}}
                                    @elseif($userVoted || !$poll->is_open || (Auth::check() && Auth::user()->can('view', $poll)))
                                        <div class="d-flex flex-column gap-3">
                                            @foreach($poll->options as $option)
                                                @php
                                                    $votesCount = $option->votes->count();
                                                    $percentage = $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100) : 0;
                                                    $myVote = Auth::check() && $option->votes->where('user_id', Auth::id())->count() > 0;
                                                @endphp
                                                <div>
                                                    <div class="d-flex justify-content-between small mb-1">
                                                        <span class="{{ $myVote ? 'fw-bold text-primary' : '' }}">
                                                            {{ $option->option_text }}
                                                            @if($myVote) <i class="bi bi-check-circle-fill ms-1"></i> @endif
                                                        </span>
                                                        <span>{{ $percentage }}%</span>
                                                    </div>
                                                    <div class="progress" style="height: 8px;">
                                                        <div class="progress-bar {{ $myVote ? 'bg-primary' : 'bg-dark' }}"
                                                            role="progressbar"
                                                            style="width: {{ $percentage }}%; opacity: {{ $myVote ? '1' : '0.7' }};">
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        @if($userVoted)
                                            <div class="mt-3 text-muted small fst-italic">
                                                <i class="bi bi-info-circle"></i> Já votaste nesta sondagem.
                                            </div>
                                        @endif
                                    @else
                                        {{-- Visitante --}}
                                        <div class="alert alert-light border mb-0 text-center small">
                                            Faz login para participar nesta votação.
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Modal de Estatísticas --}}
                            @can('view', $poll)
                                <div class="modal fade" id="pollStatsModal-{{ $poll->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="modal-title fw-bold">Detalhes da Votação</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-muted small mb-4">"{{ $poll->content }}"</p>
                                                <ul class="list-group list-group-flush">
                                                    @foreach($poll->options as $option)
                                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                            {{ $option->option_text }}
                                                            <span class="badge bg-light text-dark rounded-pill border">
                                                                {{ $option->votes->count() }} votos
                                                            </span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                <div class="mt-4 pt-3 border-top text-center">
                                                    <h2 class="fw-bold mb-0">{{ $totalVotes }}</h2>
                                                    <span class="text-muted small">Total de Votos</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endcan

                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Secção de Comentários --}}
            <div class="card border-0 shadow-sm rounded-4 mb-5 overflow-hidden">

                {{-- Cabeçalho--}}
                <div class="card-header bg-white p-4 border-bottom">
                    <h4 class="mb-0 fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-chat-dots"></i> Comentários
                    </h4>
                </div>

                <div class="card-body p-4">

                    {{-- Formulário de Comentário --}}
                    @auth
                        @can('create', [App\Models\Comment::class, $event])
                            <form id="commentForm" action="{{ route('events.comments.store', $event->id) }}" method="POST">
                                @csrf
                                <div class="d-flex align-items-start">
                                    <img src="{{ Auth::user()->getProfileImage() }}" alt="Foto" width="40" height="40"
                                        class="rounded-circle me-3 shadow-sm" style="object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <textarea id="commentBox" name="content" class="form-control bg-light"
                                            placeholder="Partilha a tua opinião..." rows="2" required></textarea>
                                        <div id="commentButtons" class="mt-2 d-flex justify-content-end gap-2"
                                            style="display: none;">
                                            <button type="button" id="cancelarBtn"
                                                class="btn btn-sm btn-link text-decoration-none text-secondary">Cancelar</button>
                                            <button type="submit" id="comentarBtn" class="btn btn-sm btn-primary rounded-pill px-4"
                                                disabled>Publicar</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @else
                            {{-- Se o user está logado mas não pode comentar --}}
                            <div class="alert alert-info py-2 small d-flex align-items-center rounded-3">
                                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                                <div>Apenas participantes confirmados podem comentar. <strong>Junta-te ao evento!</strong></div>
                            </div>
                        @endcan
                    @else
                        <div class="alert alert-light border text-center rounded-3">
                            <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none">Inicia sessão</a>
                            para participar na conversa.
                        </div>
                    @endauth

                    <hr class="my-4 opacity-10">

                    {{-- Lista de Comentários --}}
                    <div id="commentsList">
                        @forelse($event->comments()->with('user')->orderBy('created_at', 'desc')->get() as $comment)
                            <div class="d-flex mb-4">
                                <img src="{{ $comment->user ? $comment->user->getProfileImage() : 'https://placehold.co/40x40?text=X' }}"
                                    alt="Foto" width="40" height="40" class="rounded-circle me-3 shadow-sm"
                                    style="object-fit: cover;">

                                <div class="flex-grow-1 d-flex align-items-start py-2 group-hover-actions"
                                    id="comment-{{ $comment->id }}">

                                    {{-- Conteúdo --}}
                                    <div class="flex-grow-1 me-3">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <strong
                                                class="text-dark">{{ $comment->user->name ?? 'Utilizador removido' }}</strong>
                                            <small class="text-muted" style="font-size: 0.8rem;">
                                                {{ $comment->created_at->diffForHumans() }}
                                            </small>
                                        </div>

                                        <p class="mb-1 text-secondary" id="comment-content-{{ $comment->id }}">
                                            {{ $comment->content }}
                                        </p>

                                        {{-- Formulário de Edição --}}
                                        <form id="edit-form-{{ $comment->id }}" class="d-none mt-2" method="POST"
                                            action="{{ route('events.comments.update', [$event->id, $comment->id]) }}">
                                            @csrf
                                            @method('PUT')
                                            <textarea name="content"
                                                class="form-control mb-2">{{ $comment->content }}</textarea>
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-sm btn-primary">Salvar</button>
                                                <button type="button" class="btn btn-sm btn-light border"
                                                    onclick="cancelEdit({{ $comment->id }})">Cancelar</button>
                                            </div>
                                        </form>
                                    </div>

                                    {{-- Menu de Ações --}}
                                    @if(Auth::check() && (Auth::user()->can('update', $comment) || Auth::user()->can('delete', $comment)))
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light rounded-circle text-muted" type="button"
                                                data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                                                @can('update', $comment)
                                                    <li>
                                                        <a class="dropdown-item" href="#"
                                                            onclick="editComment({{ $comment->id }}); return false;">
                                                            <i class="bi bi-pencil me-2"></i> Editar
                                                        </a>
                                                    </li>
                                                @endcan

                                                @can('delete', $comment)
                                                    <li>
                                                        <form
                                                            action="{{ route('events.comments.destroy', [$event->id, $comment->id]) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger"
                                                                onclick="return confirm('Apagar este comentário?')">
                                                                <i class="bi bi-trash me-2"></i> Remover
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endcan
                                            </ul>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-chat-square-dots fs-1 mb-3 d-block opacity-25"></i>
                                <p class="mb-0">Ainda não há comentários.</p>
                                <small>Sê o primeiro a partilhar a tua opinião!</small>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>


        {{-- COLUNA DIREITA --}}
        <div class="col-lg-4">

            {{-- Detalhes do Evento --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">Detalhes do Evento</h5>

                    <ul class="list-group list-group-flush">

                        {{-- Organizador --}}
                        <li
                            class="list-group-item bg-transparent border-0 d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="d-flex align-items-center text-secondary">
                                <i class="bi bi-person-circle me-2"></i>
                                <span>Organizador</span>
                            </div>
                            <span class="fw-bold text-dark">{{ $event->creator->name ?? 'N/A' }}</span>
                        </li>

                        {{-- Preço --}}
                        <li
                            class="list-group-item bg-transparent border-0 d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="d-flex align-items-center text-secondary">
                                <i class="bi bi-tag me-2"></i>
                                <span>Preço</span>
                            </div>
                            @if($event->price > 0)
                                <span class="fw-bold text-dark">{{ $event->price }} €</span>
                            @else
                                <span
                                    class="badge bg-success bg-opacity-10 text-success border border-success px-2">Gratuito</span>
                            @endif
                        </li>

                        {{-- Capacidade --}}
                        <li
                            class="list-group-item bg-transparent border-0 d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="d-flex align-items-center text-secondary">
                                <i class="bi bi-people me-2"></i>
                                <span>Capacidade</span>
                            </div>
                            <span class="fw-bold text-dark">{{ $event->capacity }} pessoas</span>
                        </li>

                        {{-- Visibilidade --}}
                        <li
                            class="list-group-item bg-transparent border-0 d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="d-flex align-items-center text-secondary">
                                @if($event->visibility === 'public')
                                    <i class="bi bi-globe me-2"></i>
                                @else
                                    <i class="bi bi-lock me-2"></i>
                                @endif
                                <span>Visibilidade</span>
                            </div>
                            <span class="text-capitalize fw-bold text-dark">{{ $event->visibility }}</span>
                        </li>
                    </ul>

                    <hr class="my-3">

                    <ul class="list-group list-group-flush">
                        {{-- Quando --}}
                        <li class="list-group-item bg-transparent border-0 d-flex align-items-center px-0 py-3">
                            <div class="d-flex align-items-center text-secondary" style="min-width: 110px;"> {{-- Largura
                                fixa para alinhar --}}
                                <i class="bi bi-calendar-event me-2"></i>
                                <span>Quando</span>
                            </div>
                            <span class="text-dark">{{ $event->start_date->format('d/m/Y, \à\s H:i') }}</span>
                        </li>

                        {{-- Onde --}}
                        <li class="list-group-item bg-transparent border-0 d-flex align-items-center px-0 py-3">
                            <div class="d-flex align-items-center text-secondary" style="min-width: 110px;">
                                <i class="bi bi-geo-alt me-2"></i>
                                <span>Onde</span>
                            </div>
                            <span class="text-dark">{{ $event->location }}</span>
                        </li>

                    </ul>

                    {{-- LÓGICA DOS BOTÕES JOIN/LEAVE/CANCEL --}}
                    <div class="d-grid mt-4">
                        @auth
                            @php
                                $myAttendance = $event->attendees->find(Auth::id());
                            @endphp

                            @if($isOwner)
                                <button class="btn btn-warning w-100" data-bs-toggle="modal" data-bs-target="#addParticipantModal">
                                    Adicionar Participantes
                                </button>
                            @elseif(!$myAttendance)
                                <form action="{{ route('events.join', $event->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success w-100">Juntar-me ao Evento</button>
                                </form>

                            @elseif($myAttendance->membership->status === 'pending')
                                {{-- PENDENTE --}}
                                <div class="alert alert-warning py-2 text-center mb-2" style="font-size: 0.9rem;">
                                    <i class="bi bi-hourglass-split"></i> Aguardando aprovação...
                                </div>
                                <form action="{{ route('events.leave', $event->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-secondary w-100">Cancelar Candidatura</button>
                                </form>

                            @else
                                {{-- Participação CONFIRMADA --}}
                                <div class="alert alert-success py-2 text-center mb-2" style="font-size: 0.9rem;">
                                    <i class="bi bi-check-circle-fill"></i> Presença Confirmada
                                </div>

                                <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal"
                                    data-bs-target="#inviteParticipantModal">
                                    Convidar Participante
                                </button>

                                <form action="{{ route('events.leave', $event->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100">Sair do Evento</button>
                                </form>
                            @endif
                        @endauth

                        @guest
                            <a href="{{ route('login') }}" class="btn btn-primary">Faz Login para Participar</a>
                        @endguest
                    </div>

                    {{-- Botões de Criador --}}
                    @can('createPoll', $event)
                        <div class="d-grid mt-3 gap-2">
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createPollModal">
                                Criar Votação
                            </button>
                        </div>
                    @endcan

                    @can('update', $event)
                        <div class="d-grid mt-3">
                            <a href="{{ route('events.edit', $event->id) }}" class="btn btn-success">
                                <i class="bi bi-pencil"></i> Editar Evento
                            </a>
                        </div>
                    @endcan

                    @can('delete', $event)
                        <div class="d-grid mt-2">
                            <form action="{{ route('events.destroy', ['id' => $event->id]) }}" method="POST"
                                onsubmit="return confirm('Tens a certeza?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">Eliminar</button>
                            </form>
                        </div>
                    @endcan
                </div>

                {{-- Botão de Reportar --}}
                @can('create', [App\Models\Report::class, $event])
                    <div class="mt-3 text-center border-top pt-3">
                        <button type="button" class="btn btn-link text-danger text-decoration-none btn-sm"
                            data-bs-toggle="modal" data-bs-target="#reportModal">
                            <i class="bi bi-flag"></i> Reportar Evento
                        </button>
                    </div>
                @endcan
            </div>

            {{-- Card Participantes --}}
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    @php
                        $confirmedAttendees = $event->attendees->where('membership.status', 'confirmed');
                    @endphp

                    <h5 class="card-title mb-3">
                        Participantes
                        <span class="badge bg-secondary float-end">{{ $confirmedAttendees->count() }}</span>
                    </h5>

                    @if($event->attendees->isEmpty())
                        <p class="text-muted small">Sê o primeiro a participar!</p>
                    @else
                        <div class="d-flex flex-column gap-3">
                            @foreach($confirmedAttendees->take(5) as $attendee)
                                <div class="d-flex align-items-center">
                                    <img src="{{ $attendee->getProfileImage() }}" alt="{{ $attendee->name }}"
                                        class="rounded-circle me-2" width="40" height="40" style="object-fit: cover;">
                                    <div>
                                        <a href="{{ route('users.show', $attendee->id) }}"
                                            class="fw-bold d-block text-dark text-decoration-none">
                                            {{ $attendee->name }}
                                        </a>
                                        <small class="text-muted">Confirmado</small>
                                    </div>
                                </div>
                            @endforeach

                            <div class="text-center pt-2 border-top">
                                <button type="button" class="btn btn-link btn-sm text-decoration-none" data-bs-toggle="modal"
                                    data-bs-target="#attendeesModal">
                                    Ver todos
                                </button>
                            </div>

                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- POP UP DE CRIAR VOTAÇÃO --}}
    @can('createPoll', $event)
        <div class="modal fade" id="createPollModal" tabindex="-1" aria-labelledby="createPollModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createPollModalLabel">Criar Votação</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-body">
                        <form id="pollForm" action="{{ route('poll.store', $event->id) }}" method="POST">
                            @csrf
                            <label class="form-label">Pergunta:</label>
                            <input class="form-control mb-3" type="text" name="content" required>

                            <label class="form-label">Opções (mínimo 2):</label>
                            <div id="options-container">
                                <div class="input-group mb-2">
                                    <input class="form-control" type="text" name="options[]" required>
                                    <button type="button" class="btn btn-danger remove-option">X</button>
                                </div>
                                <div class="input-group mb-2">
                                    <input class="form-control" type="text" name="options[]" required>
                                    <button type="button" class="btn btn-danger remove-option">X</button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary mt-2 add-option-btn">Adicionar Opção</button>
                            <div class="mt-4 text-end">
                                <button type="submit" class="btn btn-success">Criar Votação</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    {{-- POP UP DE PARTICIPANTES --}}
    <div class="modal fade" id="attendeesModal" tabindex="-1" aria-labelledby="attendeesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                <div class="modal-header border-0 bg-light px-4 py-3">
                    <div>
                        <h5 class="modal-title fw-bold text-dark" id="attendeesModalLabel">Participantes</h5>
                        <p class="mb-0 text-muted small">
                            Total de confirmados: {{ $event->attendees->where('membership.status', 'confirmed')->count() }}
                        </p>
                    </div>
                    <button type="button" class="btn-close bg-white rounded-circle shadow-sm p-2" data-bs-dismiss="modal"
                        aria-label="Close" style="opacity: 1;"></button>
                </div>

                <div class="modal-body px-2 bg-light">
                    <div class="d-flex flex-column gap-2">
                        @forelse($event->attendees->where('membership.status', 'confirmed') as $attendee)

                            <div id="attendee-row-{{ $attendee->id }}"
                                class="attendee-card d-flex align-items-center p-3 bg-white rounded-3 shadow-sm position-relative">

                                {{-- Imagem com Borda --}}
                                <div class="flex-shrink-0 position-relative">
                                    <img src="{{ $attendee->getProfileImage() }}" alt="{{ $attendee->name }}"
                                        class="rounded-circle border border-2 border-white shadow-sm" width="48" height="48"
                                        style="object-fit: cover;">
                                </div>

                                {{-- 2. Informação --}}
                                <div class="flex-grow-1 ms-3 min-w-0">
                                    <a href="{{ route('users.show', $attendee->id) }}"
                                        class="fw-bold text-dark text-decoration-none text-truncate d-block stretched-link"
                                        style="max-width: 90%;">
                                        {{ $attendee->name }}
                                    </a>
                                    <div class="d-flex align-items-center text-muted small mt-1">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        <span>Desde
                                            {{ $attendee->membership->joined_at ? \Carbon\Carbon::parse($attendee->membership->joined_at)->format('d M, Y') : 'N/A' }}</span>
                                    </div>
                                </div>

                                {{-- 3. Ações  --}}
                                <div class="flex-shrink-0 ms-2 position-relative" style="z-index: 2;">
                                    @can('removeAttendee', $event)
                                        @if($attendee->id !== Auth::id())
                                            <form
                                                action="{{ route('events.attendee.remove', ['event' => $event->id, 'user' => $attendee->id]) }}"
                                                method="POST" onsubmit="handleKick(event, {{ $attendee->id }})">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="btn btn-icon btn-light text-danger rounded-circle shadow-sm remove-btn"
                                                    title="Remover do evento" data-bs-toggle="tooltip">
                                                    <i class="bi bi-person-x-fill"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </div>

                        @empty
                            <div class="text-center py-5">
                                <div class="bg-white rounded-circle d-inline-flex p-4 mb-3 shadow-sm text-muted">
                                    <i class="bi bi-people fs-1 opacity-50"></i>
                                </div>
                                <h6 class="fw-bold text-secondary">Ainda sem participantes</h6>
                                <p class="text-muted small mb-0">Partilha o evento para começares a ver pessoas aqui!</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4"
                        data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- POP UP de Report --}}
    @auth
        <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-danger" id="reportModalLabel">Reportar Evento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Estás prestes a denunciar o evento <strong>{{ $event->title }}</strong>. Por favor, indica o motivo.
                        </p>

                        <form action="{{ route('events.report', $event->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="reason" class="form-label">Motivo</label>
                                <select name="reason" id="reason" class="form-select" required>
                                    <option value="" selected disabled>Seleciona um motivo...</option>
                                    <option value="spam">Spam</option>
                                    <option value="fraud">Fraude / Esquema</option>
                                    <option value="inappropriate">Conteúdo Inapropriado</option>
                                    <option value="misleading">Informação Enganosa</option>
                                    <option value="other">Outro</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="details" class="form-label">Detalhes Adicionais (Opcional)</label>
                                <textarea name="details" id="details" class="form-control" rows="3"
                                    placeholder="Explica brevemente o problema..."></textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-danger">Enviar Denúncia</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endauth


    {{-- Pop up adicionar users --}}
    <div class="modal fade" id="addParticipantModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Adicionar Participante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('events.addUser', $event->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <label class="form-label">Email do utilizador:</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Adicionar</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    {{-- Pop up convidar participante --}}
    <div class="modal fade" id="inviteParticipantModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <form action="{{ route('events.invite', $event->id) }}" method="POST">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">Convidar Participante</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <label>Email do utilizador</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Enviar Convite</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/event_poll.js') }}"></script>
@endpush