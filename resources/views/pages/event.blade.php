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
            
            {{-- Votações --}}
            @if($openPolls->isNotEmpty())
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Votações Abertas</h5>
                        </div>

                        <hr class="my-4">

                        @foreach($openPolls as $poll)
                            <div class="mb-4 p-3 border rounded bg-light bg-opacity-25">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <p class="fw-semibold mb-0">{{ $poll->content }}</p>

                                    <div class="d-flex align-items-center gap-2">
                                        @if($canDeletePoll)
                                            {{-- Fechar Votação --}}
                                            @if($poll->is_open)
                                                <form action="{{ route('poll.close', $poll->id) }}" method="POST" onsubmit="return confirm('Tens a certeza que queres fechar esta votação?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                        <i class="bi bi-lock-fill"></i> Fechar
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            <form action="{{ route('poll.destroy', $poll->id) }}" method="POST" onsubmit="return confirm('Tens a certeza que queres eliminar esta votação?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                                
                                <form action="{{ route('poll.vote', $poll->id) }}" method="POST">
                                    @csrf
                                    @foreach($poll->options as $option)
                                        <div class="form-check mb-1">
                                            <input class="form-check-input" type="radio" name="option_id" id="option-{{ $option->id }}" value="{{ $option->id }}" required>
                                            <label class="form-check-label" for="option-{{ $option->id }}">
                                                {{ $option->option_text }}
                                            </label>
                                        </div>
                                    @endforeach
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <button type="submit" class="btn btn-primary btn-sm mt-2">Votar</button>
                                        
                                        @if($canDeletePoll)
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#pollStatsModal-{{ $poll->id }}">
                                                <i class="bi bi-bar-chart"></i> Estatísticas
                                            </button>
                                        @endif
                                    </div>
                                </form>

                                {{-- Pop up estatisticas da votação --}}
                                <div class="modal fade" id="pollStatsModal-{{ $poll->id }}" tabindex="-1" aria-labelledby="pollStatsModalLabel-{{ $poll->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="pollStatsModalLabel-{{ $poll->id }}">Estatísticas da Votação</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                @php
                                                    $totalVotes = $poll->options->sum(fn($opt) => $opt->votes->count());
                                                @endphp

                                                <p><strong>Total de Votos:</strong> {{ $totalVotes }}</p>

                                                @foreach($poll->options as $option)
                                                    @php
                                                        $votesCount = $option->votes->count();
                                                        $percentage = $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100) : 0;
                                                    @endphp

                                                    <div class="mb-2">
                                                        <strong>{{ $option->option_text }}</strong>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%;" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                                                {{ $votesCount }} ({{ $percentage }}%)
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Votações Encerradas --}}
            @if($closedPolls->isNotEmpty() && $canDeletePoll)
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Votações Encerradas</h5>
                        </div>

                        <hr class="my-4">

                        @foreach($closedPolls as $poll)
                            <div class="mb-4 p-3 border rounded bg-light bg-opacity-25">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <p class="fw-semibold mb-0">{{ $poll->content }}</p>

                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-secondary">Encerrada</span>

                                        @if($canDeletePoll)
                                            <form action="{{ route('poll.destroy', $poll->id) }}" method="POST" 
                                                onsubmit="return confirm('Tens a certeza que queres eliminar esta votação?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </div>

                                {{-- Vote form is disabled --}}
                                <form>
                                    @foreach($poll->options as $option)
                                        <div class="form-check mb-1">
                                            <input class="form-check-input" type="radio" disabled>
                                            <label class="form-check-label">
                                                {{ $option->option_text }}
                                            </label>
                                        </div>
                                    @endforeach
                                    
                                    <div class="d-flex justify-content-end align-items-center mb-2 mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#pollStatsModal-{{ $poll->id }}">
                                            <i class="bi bi-bar-chart"></i> Estatísticas
                                        </button>
                                    </div>
                                </form>

                                {{-- Pop up estatisticas da votação --}}
                                <div class="modal fade" id="pollStatsModal-{{ $poll->id }}" tabindex="-1" aria-labelledby="pollStatsModalLabel-{{ $poll->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="pollStatsModalLabel-{{ $poll->id }}">Estatísticas da Votação</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                @php
                                                    $totalVotes = $poll->options->sum(fn($opt) => $opt->votes->count());
                                                @endphp

                                                <p><strong>Total de Votos:</strong> {{ $totalVotes }}</p>

                                                @foreach($poll->options as $option)
                                                    @php
                                                        $votesCount = $option->votes->count();
                                                        $percentage = $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100) : 0;
                                                    @endphp

                                                    <div class="mb-2">
                                                        <strong>{{ $option->option_text }}</strong>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%;" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                                                {{ $votesCount }} ({{ $percentage }}%)
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>
            @endif



            {{-- Card dos Comentários --}}
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">Comentários</h5>

                    @auth
                        @php
                            $canComment = Auth::id() === $event->user_id || Auth::user()->can('create', [App\Models\Comment::class, $event]);
                        @endphp

                        @if($canComment)
                            <form id="commentForm" action="{{ route('events.comments.store', $event->id) }}" method="POST">
                                @csrf
                                <div class="d-flex align-items-start">
                                    <img src="{{ Auth::user()->getProfileImage() }}" alt="Foto" width="40" height="40"
                                        class="rounded-circle me-3" style="object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <textarea id="commentBox" name="content" class="form-control"
                                            placeholder="Escreve um comentário..." rows="2" required></textarea>
                                        <div id="commentButtons" class="mt-2 d-flex justify-content-end gap-2"
                                            style="display: none;">
                                            <button type="button" id="cancelarBtn"
                                                class="btn btn-sm btn-link text-decoration-none text-secondary">Cancelar</button>
                                            <button type="submit" id="comentarBtn" class="btn btn-sm btn-primary"
                                                disabled>Comentar</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-info py-2 small">
                                <i class="bi bi-info-circle me-1"></i>
                                Apenas participantes confirmados podem comentar. Junta-te ao evento!
                            </div>
                        @endif
                    @else
                        <div class="alert alert-light border text-center">
                            <a href="{{ route('login') }}" class="fw-bold">Inicie sessão</a> para participar na conversa.
                        </div>
                    @endauth

                    <hr class="my-4">

                    {{-- Lista de Comentários --}}
                    <div id="commentsList">
                        @forelse($event->comments()->with('user')->orderBy('created_at', 'desc')->get() as $comment)
                            <div class="d-flex mb-4">
                                <img src="{{ $comment->user ? $comment->user->getProfileImage() : 'https://placehold.co/40x40?text=X' }}"
                                    alt="Foto" width="40" height="40" class="rounded-circle me-3" style="object-fit: cover;">

                                <div class="flex-grow-1 d-flex align-items-start py-2" id="comment-{{ $comment->id }}">

                                    {{-- Conteúdo do comentário --}}
                                    <div class="flex-grow-1 me-3">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <strong>{{ $comment->user->name ?? 'Utilizador removido' }}</strong>
                                            <small class="text-muted"
                                                style="font-size: 0.85rem;">{{ $comment->created_at->diffForHumans() }}</small>
                                        </div>

                                        {{-- Texto normal / textarea de edição --}}
                                        <p id="comment-content-{{ $comment->id }}">{{ $comment->content }}</p>
                                        <form id="edit-form-{{ $comment->id }}" class="d-none" method="POST"
                                            action="{{ route('events.comments.update', [$event->id, $comment->id]) }}">
                                            @csrf
                                            @method('PUT')
                                            <textarea name="content"
                                                class="form-control mb-1">{{ $comment->content }}</textarea>
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-sm btn-primary">Salvar</button>
                                                <button type="button" class="btn btn-sm btn-secondary"
                                                    onclick="cancelEdit({{ $comment->id }})">Cancelar</button>
                                            </div>
                                        </form>
                                    </div>

                                    {{-- Botão de menu --}}
                                    <div class="flex-shrink-0">
                                        <button
                                            class="btn btn-light btn-sm rounded-circle d-flex justify-content-center align-items-center"
                                            type="button" data-bs-toggle="dropdown"
                                            style="background: transparent; border: none; width: 32px; height: 32px; transition: border 0.2s;"
                                            onmouseover="this.style.border='1px solid #d3d3d3';"
                                            onmouseout="this.style.border='none';">
                                            ☰
                                        </button>
                                        @auth
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                @if(Auth::id() === $comment->user_id)
                                                    <li><a class="dropdown-item" href="#"
                                                            onclick="editComment({{ $comment->id }}); return false;">Editar</a></li>
                                                @endif

                                                @if(Auth::id() === $comment->user_id || Auth::user()->roles->contains('id', 2) || Auth::id() === $event->creator_id)
                                                    <li>
                                                        <form
                                                            action="{{ route('events.comments.destroy', [$event->id, $comment->id]) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger"
                                                                onclick="return confirm('Tens a certeza que queres remover este comentário?');">
                                                                Remover
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endif
                                                <li><a class="dropdown-item" href="#">Reportar</a></li>
                                            </ul>
                                        @endauth
                                    </div>
                                </div>
                            </div>

                        @empty
                            <p class="text-muted text-center py-3">Ainda não há comentários. Sê o primeiro!</p>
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
                        <li class="list-group-item bg-transparent border-0 d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="d-flex align-items-center text-secondary">
                                <i class="bi bi-person-circle me-2"></i> 
                                <span>Organizador</span>
                            </div>
                            <span class="fw-bold text-dark">{{ $event->creator->name ?? 'N/A' }}</span>
                        </li>

                        {{-- Preço --}}
                        <li class="list-group-item bg-transparent border-0 d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="d-flex align-items-center text-secondary">
                                <i class="bi bi-tag me-2"></i>
                                <span>Preço</span>
                            </div>
                            @if($event->price > 0)
                                <span class="fw-bold text-dark">{{ $event->price }} €</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success px-2">Gratuito</span>
                            @endif
                        </li>

                        {{-- Capacidade --}}
                        <li class="list-group-item bg-transparent border-0 d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="d-flex align-items-center text-secondary">
                                <i class="bi bi-people me-2"></i>
                                <span>Capacidade</span>
                            </div>
                            <span class="fw-bold text-dark">{{ $event->capacity }} pessoas</span>
                        </li>

                        {{-- Visibilidade --}}
                        <li class="list-group-item bg-transparent border-0 d-flex justify-content-between align-items-center px-0 py-3">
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
                            <div class="d-flex align-items-center text-secondary" style="min-width: 110px;"> {{-- Largura fixa para alinhar --}}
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
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="attendeesModalLabel">Participantes do Evento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="list-group list-group-flush">
                        @forelse($event->attendees->where('membership.status', 'confirmed') as $attendee)

                            <div id="attendee-row-{{ $attendee->id }}"
                                class="list-group-item d-flex align-items-center px-2 py-2">

                                {{-- 1. Imagem --}}
                                <img src="{{ $attendee->getProfileImage() }}" alt="{{ $attendee->name }}"
                                    class="rounded-circle me-3" width="40" height="40" style="object-fit: cover;">

                                {{-- 2. Nome e Data --}}
                                <div class="flex-grow-1">
                                    <a href="{{ route('users.show', $attendee->id) }}"
                                        class="fw-bold d-block text-dark text-decoration-none">
                                        {{ $attendee->name }}
                                    </a>
                                    <small class="text-muted">
                                        Entrou em
                                        {{ $attendee->membership->joined_at ? \Carbon\Carbon::parse($attendee->membership->joined_at)->format('d/m/Y') : 'N/A' }}
                                    </small>
                                </div>

                                {{-- 3. Botão de Remover --}}
                                @can('removeAttendee', $event)
                                    @if($attendee->id !== Auth::id())
                                        <form
                                            action="{{ route('events.attendee.remove', ['event' => $event->id, 'user' => $attendee->id]) }}"
                                            method="POST" class="ms-auto remove-attendee-form ps-2"
                                            data-attendee-id="{{ $attendee->id }}">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-link p-0 text-decoration-none text-muted remove-btn"
                                                title="Remover participante" style="transition: color 0.2s ease;">
                                                <i class="bi bi-x-lg" style="font-size: 1.1rem;"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endcan

                            </div>
                        @empty
                            <p class="text-center text-muted py-3">Ainda não há participantes confirmados.</p>
                        @endforelse
                    </div>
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