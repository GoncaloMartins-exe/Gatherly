@extends('layouts.app')

@section('title', $event->title . ' - Gatherly')

@section('content')

    {{-- MENSAGENS DE FEEDBACK --}}
    <div class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info border-0 shadow-sm rounded-3 d-flex align-items-center" role="alert">
                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                <div>{{ session('info') }}</div>
            </div>
        @endif
    </div>

    {{-- 1. HERO SECTION --}}
    <div class="container mb-5">

        {{-- Imagem --}}
        <div class="event-cover rounded-4 shadow-sm position-relative mb-4">
            <img src="{{ $event->getEventImage() }}"
                alt="{{ $event->title }}" class="w-100 h-100 object-fit-cover rounded-4">

            {{-- Categoria --}}
            @if($event->categories->isNotEmpty())
                <div class="position-absolute bottom-0 start-0 m-3 d-flex flex-wrap gap-2">
                    @foreach($event->categories as $category)
                        <span class="badge rounded-pill bg-white text-dark shadow-sm px-3 py-2 fw-bold">
                            {{ $category->name }}
                        </span>
                    @endforeach
                </div>
            @endif

            {{-- Privacidade --}}
            <div class="position-absolute top-0 end-0 m-3">
                <span class="badge rounded-pill bg-dark bg-opacity-75 backdrop-blur px-3 py-2">
                    <i class="bi {{ $event->visibility === 'public' ? 'bi-globe' : 'bi-lock-fill' }} me-1"></i>
                    {{ ucfirst($event->visibility) }}
                </span>
            </div>
        </div>

        {{-- Cabeçalho de Texto --}}
        <div class="row">
            <div class="col-lg-8">
                {{-- Data --}}
                <div class="text-uppercase text-danger fw-bold mb-2 small" style="letter-spacing: 1px;">
                    {{ $event->start_date->format('D, d M Y • H:i') }}
                </div>

                {{-- Título --}}
                <h1 class="display-5 fw-bold text-dark mb-3">{{ $event->title }}</h1>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-5">

            {{-- COLUNA ESQUERDA --}}
            <div class="col-lg-8">

                {{-- Localização e Mapa --}}
                <div class="mb-4">
                    <div class="d-flex align-items-center text-dark mb-2">
                        <i class="bi bi-geo-alt-fill me-2 fs-5 text-danger"></i>
                        <span class="fs-5 fw-bold">{{ $event->location }}</span>
                    </div>

                    {{-- Contentor do Mapa --}}
                    @if($event->latitude && $event->longitude)
                        <div id="event-map" class="rounded-4 shadow-sm border" style="height: 300px; width: 100%;"></div>
                    @endif
                </div>

                {{-- SOBRE O EVENTO --}}
                <div class="mb-5">
                    <h4 class="fw-bold text-dark mb-3"><i class="bi bi-file-text me-2 text-primary"></i>Sobre o Evento</h4>
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 text-secondary" style="line-height: 1.6;">
                            {!! nl2br(e($event->description)) !!}
                        </div>
                    </div>
                </div>

                {{-- MENSAGENS DO ORGANIZADOR --}}
                @php
                    $isOwner = Auth::check() && $event->isOwner(Auth::user());
                    $hasMessages = $event->messages && $event->messages->isNotEmpty();
                @endphp

                @if($hasMessages || $isOwner)
                    <div class="mb-5">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="fw-bold text-dark mb-0">
                                <i class="bi bi-megaphone-fill me-2 text-warning"></i>Comunicados
                            </h4>

                            @if($isOwner)
                                <button class="btn btn-sm btn-outline-dark rounded-pill" data-bs-toggle="modal"
                                    data-bs-target="#createMessageModal">
                                    <i class="bi bi-plus-lg me-1"></i> Novo Aviso
                                </button>
                            @endif
                        </div>

                        @if($hasMessages)
                            <div class="d-flex flex-column gap-3">
                                @foreach($event->messages as $message)
                                    <div class="card border-0 shadow-sm rounded-4 border-start border-4 border-warning">
                                        <div class="card-body p-4">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="fw-bold text-dark mb-0">
                                                    {{ $message->subject ?? 'Aviso Importante' }}
                                                </h6>
                                                <small class="text-muted">
                                                    {{ $message->created_at->format('d M • H:i') }}
                                                </small>
                                            </div>
                                            <p class="mb-0 text-secondary" style="white-space: pre-wrap;">{{ $message->content }}</p>

                                            @if($isOwner)
                                                <div class="mt-2 text-end">
                                                    <form action="{{ route('events.message.destroy', $message->id) }}" method="POST"
                                                        class="d-inline">
                                                        @csrf @method('DELETE')
                                                        <button type="submit"
                                                            class="btn btn-link text-danger p-0 small text-decoration-none"
                                                            onclick="return confirm('Apagar este comunicado?')">
                                                            <small>Remover</small>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-light border border-warning border-dashed text-center text-muted rounded-4">
                                <i class="bi bi-megaphone fs-4 d-block mb-2 opacity-50"></i>
                                Ainda não publicaste nenhum comunicado oficial.
                            </div>
                        @endif
                    </div>
                @endif

                {{-- VOTAÇÕES --}}
                @if($event->polls->isNotEmpty())
                    <div class="mb-5">
                        <h4 class="fw-bold text-dark mb-3"><i class="bi bi-bar-chart-line me-2 text-success"></i>Sondagens</h4>
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-body p-0">
                                @foreach($event->polls->sortByDesc('is_open') as $poll)
                                    @php
                                        $userVoted = $poll->hasUserVoted(Auth::user());
                                        $totalVotes = $poll->votes->count();
                                    @endphp

                                    <div class="p-4 border-bottom {{ !$poll->is_open ? 'bg-light' : '' }}">
                                        {{-- Cabeçalho da Poll --}}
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

                                            {{-- Dropdown de Ações--}}
                                            @if(Auth::check() && (Auth::user()->can('view', $poll) || Auth::user()->can('update', $poll) || Auth::user()->can('delete', $poll)))
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light rounded-circle" type="button"
                                                        data-bs-toggle="dropdown" aria-label="Opções da sondagem">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                        @can('view', $poll)
                                                            <li>
                                                                <button class="dropdown-item" data-bs-toggle="modal"
                                                                    data-bs-target="#pollStatsModal-{{ $poll->id }}">
                                                                    <i class="bi bi-eye me-2"></i> Ver Detalhes
                                                                </button>
                                                            </li>
                                                        @endcan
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

                                        {{-- Poll --}}
                                        <div>
                                            @if($event->status === 'cancelled')
                                                <div class="alert alert-secondary py-2 small d-flex align-items-center mb-3 bg-light border-0 text-muted">
                                                    <i class="bi bi-lock-fill me-2"></i> Votação indisponível (Evento Cancelado)
                                                </div>

                                                <div class="d-flex flex-column gap-3 opacity-50">
                                                    @foreach($poll->options as $option)
                                                        @php
                                                            $votesCount = $option->votes->count();
                                                            $percentage = $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100) : 0;
                                                        @endphp
                                                        <div>
                                                            <div class="d-flex justify-content-between small mb-1">
                                                                <span>{{ $option->option_text }}</span>
                                                                <span>{{ $percentage }}%</span>
                                                            </div>
                                                            <div class="progress" style="height: 8px;">
                                                                <div class="progress-bar bg-secondary" role="progressbar"
                                                                    style="width: {{ $percentage }}%;"></div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                            @elseif($poll->is_open && !$userVoted && Auth::check() && !Auth::user()->can('view', $poll))
                                                <form action="{{ route('poll.vote', $poll->id) }}" method="POST">
                                                    @csrf
                                                    <div class="d-flex flex-column gap-3 mb-4">
                                                        @foreach($poll->options as $option)
                                                            <div class="position-relative">
                                                                <input type="radio" class="poll-radio-input" name="option_id"
                                                                    id="opt-{{ $option->id }}" value="{{ $option->id }}" required>
                                                                <label
                                                                    class="poll-option-label w-100 p-3 rounded-3 d-flex align-items-center justify-content-between"
                                                                    for="opt-{{ $option->id }}">
                                                                    <span class="fw-medium">{{ $option->option_text }}</span>
                                                                    <i class="bi bi-check-circle-fill fs-5 poll-check-icon"></i>
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <button type="submit" class="btn btn-dark btn-sm px-4 rounded-pill">Votar</button>
                                                </form>

                                            {{-- Ver Resultados --}}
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
                                                    <div class="mt-3 text-muted small fst-italic"><i class="bi bi-info-circle"></i> Já
                                                        votaste nesta sondagem.</div>
                                                @endif
                                            @else
                                                <div class="alert alert-light border mb-0 text-center small">
                                                    <a href="{{ route('login') }}" class="fw-bold">Faz login</a> para participar.
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Modal Estatísticas --}}
                                    @can('view', $poll)
                                        <div class="modal fade" id="pollStatsModal-{{ $poll->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title fw-bold">Resultados Detalhados</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p class="text-muted small mb-3">"{{ $poll->content }}"</p>
                                                        <ul class="list-group list-group-flush">
                                                            @foreach($poll->options as $option)
                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                                    {{ $option->option_text }}
                                                                    <span
                                                                        class="badge bg-light text-dark rounded-pill border">{{ $option->votes->count() }}
                                                                        votos</span>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endcan
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                {{-- COMENTÁRIOS --}}
                <div>
                    <h4 class="fw-bold text-dark mb-3"><i class="bi bi-chat-dots me-2 text-info"></i>Comentários</h4>
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4">

                            {{-- Form --}}
                            @auth
                                @can('create', [App\Models\Comment::class, $event])
                                    <form id="commentForm" action="{{ route('events.comments.store', $event->id) }}" method="POST"
                                        class="mb-4">
                                        @csrf
                                        <div class="d-flex align-items-start">
                                            <img src="{{ Auth::user()->getProfileImage() }}" 
                                                 alt="Foto de {{ Auth::user()->name }}" 
                                                 width="40" height="40"
                                                 class="rounded-circle me-3 shadow-sm object-fit-cover">
                                            <div class="flex-grow-1">
                                                <textarea id="commentBox" name="content"
                                                    class="form-control bg-light border-0 rounded-3 p-3"
                                                    placeholder="Partilha a tua opinião..." rows="2" required></textarea>
                                                <div id="commentButtons" class="mt-2 d-flex justify-content-end gap-2"
                                                    style="display: none;">
                                                    <button type="button" id="cancelarBtn"
                                                        class="btn btn-sm btn-link text-decoration-none text-secondary">Cancelar</button>
                                                    <button type="submit" id="comentarBtn"
                                                        class="btn btn-sm btn-primary rounded-pill px-4" disabled>Publicar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                @else
                                    <div class="alert alert-info py-2 small d-flex align-items-center rounded-3 mb-4">
                                        <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                                        <div>Apenas participantes confirmados podem comentar. <strong>Junta-te ao evento!</strong>
                                        </div>
                                    </div>
                                @endcan
                            @else
                                <div class="alert alert-light border text-center rounded-3 mb-4">
                                    <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none">Inicia
                                        sessão</a> para participar na conversa.
                                </div>
                            @endauth

                            {{-- Lista --}}
                            <div id="commentsList" class="overflow-auto pe-2" style="max-height: 500px;">
                                @forelse($event->comments()->with('user')->orderBy('created_at', 'desc')->get() as $comment)
                                        <img src="{{ $comment->user ? $comment->user->getProfileImage() : 'https://placehold.co/40x40?text=?' }}"
                                            alt="Foto de {{ $comment->user->name ?? 'Utilizador' }}" width="40" height="40"
                                            class="rounded-circle me-3 shadow-sm object-fit-cover">

                                        <div class="flex-grow-1 d-flex align-items-start group-hover-actions"
                                            id="comment-{{ $comment->id }}">
                                            <div class="flex-grow-1 me-3 p-3 bg-light rounded-4">
                                                <div class="d-flex align-items-center justify-content-between mb-1">
                                                    <strong
                                                        class="text-dark">{{ $comment->user->name ?? 'Utilizador removido' }}</strong>
                                                    <small class="text-muted"
                                                        style="font-size: 0.75rem;">{{ $comment->created_at->diffForHumans() }}</small>
                                                </div>
                                                <p class="mb-0 text-secondary text-break"
                                                    id="comment-content-{{ $comment->id }}">{{ $comment->content }}</p>


                                                {{-- VOTOS --}}
                                                <div class="d-flex align-items-center gap-3">

                                                    {{-- Upvote --}}
                                                    <button type="button"
                                                        class="btn btn-sm p-0 border-0 d-flex align-items-center gap-1 js-vote-btn vote-btn-up-{{ $comment->id }} {{ $comment->user_vote === 'up' ? 'text-primary' : 'text-muted' }}"
                                                        data-id="{{ $comment->id }}" data-type="up" {{ $event->status === 'cancelled' ? 'disabled' : '' }} title="Concordo">

                                                        <i
                                                            class="bi {{ $comment->user_vote === 'up' ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up' }} fs-5"></i>
                                                        <span class="count-up-{{ $comment->id }} small fw-bold">
                                                            {{ $comment->upvotesCount() > 0 ? $comment->upvotesCount() : '' }}
                                                        </span>
                                                    </button>

                                                    {{-- Downvote --}}
                                                    <button type="button"
                                                        class="btn btn-sm p-0 border-0 d-flex align-items-center gap-1 js-vote-btn vote-btn-down-{{ $comment->id }} {{ $comment->user_vote === 'down' ? 'text-danger' : 'text-muted' }}"
                                                        data-id="{{ $comment->id }}" data-type="down" {{ $event->status === 'cancelled' ? 'disabled' : '' }} title="Discordo">

                                                        <i
                                                            class="bi {{ $comment->user_vote === 'down' ? 'bi-hand-thumbs-down-fill' : 'bi-hand-thumbs-down' }} fs-5"></i>
                                                        <span class="count-down-{{ $comment->id }} small fw-bold">
                                                            {{ $comment->downvotesCount() > 0 ? $comment->downvotesCount() : '' }}
                                                        </span>
                                                    </button>

                                                </div>

                                                {{-- Form Edição --}}
                                                <form id="edit-form-{{ $comment->id }}" class="d-none mt-2" method="POST"
                                                    action="{{ route('events.comments.update', [$event->id, $comment->id]) }}">
                                                    @csrf @method('PUT')
                                                    <textarea name="content"
                                                        class="form-control mb-2 bg-white">{{ $comment->content }}</textarea>
                                                    <div class="d-flex gap-2">
                                                        <button type="submit" class="btn btn-sm btn-primary">Salvar</button>
                                                        <button type="button" class="btn btn-sm btn-light border"
                                                            onclick="cancelEdit({{ $comment->id }})">Cancelar</button>
                                                    </div>
                                                </form>
                                            </div>

                                            {{-- Menu dropdown --}}
                                            @auth
                                                @if(Auth::user()->can('update', $comment) || Auth::user()->can('delete', $comment) || Auth::id() !== $comment->user_id)

                                                    <div class="dropdown mt-2">
                                                        <button class="btn btn-sm btn-link text-muted p-0" type="button"
                                                            data-bs-toggle="dropdown" aria-label="Opções do comentário">
                                                            <i class="bi bi-three-dots-vertical"></i>
                                                        </button>

                                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                                                            {{-- OPÇÃO EDITAR (Só Autor/Admin) --}}
                                                            @can('update', $comment)
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        onclick="editComment({{ $comment->id }}); return false;">
                                                                        <i class="bi bi-pencil me-2"></i> Editar
                                                                    </a>
                                                                </li>
                                                            @endcan

                                                            {{-- OPÇÃO REMOVER (Só Autor/Admin/Owner do Evento) --}}
                                                            @can('delete', $comment)
                                                                <li>
                                                                    <form
                                                                        action="{{ route('events.comments.destroy', [$event->id, $comment->id]) }}"
                                                                        method="POST">
                                                                        @csrf @method('DELETE')
                                                                        <button type="submit" class="dropdown-item text-danger"
                                                                            onclick="return confirm('Apagar este comentário?')">
                                                                            <i class="bi bi-trash me-2"></i> Remover
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            @endcan

                                                            @if((Auth::user()->can('update', $comment) || Auth::user()->can('delete', $comment)) && Auth::id() !== $comment->user_id)
                                                                <li>
                                                                    <hr class="dropdown-divider">
                                                                </li>
                                                            @endif

                                                            {{-- OPÇÃO REPORTAR --}}
                                                            @if(Auth::id() !== $comment->user_id)
                                                                <li>
                                                                    <a class="dropdown-item text-warning" href="#" data-bs-toggle="modal"
                                                                        data-bs-target="#reportCommentModal"
                                                                        onclick="prepareCommentReport({{ $comment->id }})">
                                                                        <i class="bi bi-flag me-2"></i> Reportar
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                @endif
                                            @endauth
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-4 text-muted">
                                        <p class="mb-0">Ainda não há comentários.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

            </div> {{-- FIM COLUNA ESQUERDA --}}


            {{-- COLUNA DIREITA --}}
            <div class="col-lg-4">
                <div class="sticky-sidebar">

                    {{-- AVISO DE CANCELAMENTO --}}
                    @if($event->status === 'cancelled')
                        <div class="alert alert-danger shadow-sm mb-4 border-danger animate__animated animate__fadeIn">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-x-octagon-fill fs-1 me-3"></i>
                                <div>
                                    <h5 class="alert-heading fw-bold mb-1">Evento Cancelado</h5>
                                    <p class="mb-0 small">Este evento foi cancelado pelo organizador. As inscrições estão
                                        encerradas.</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- CARD DE PARTICIPAÇÃO --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            @auth
                                @php
                                    $myAttendance = $event->attendees->find(Auth::id());
                                    $status = $myAttendance ? $myAttendance->pivot->status : null;
                                    $isOwner = $event->isOwner(Auth::user());
                                    $isConfirmed = $status === 'confirmed';
                                @endphp

                                {{-- 1. SE O EVENTO ESTIVER CANCELADO --}}
                                @if($event->status === 'cancelled')
                                    <div class="text-center py-3">
                                        <button class="btn btn-secondary w-100 disabled" disabled>
                                            <i class="bi bi-slash-circle me-2"></i> Inscrições Fechadas
                                        </button>
                                        @if($status)
                                            <div class="mt-3 text-muted small">
                                                A tua inscrição: <span
                                                    class="badge bg-light text-dark border">{{ ucfirst($status) }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- 2. SE O EVENTO NÃO ESTIVER CANCELADO --}}
                                @else

                                    {{-- Ações de Gestão (Convidar/Adicionar) --}}
                                    @if($isOwner || $isConfirmed)
                                        @if($event->status === 'scheduled' || $event->status === 'ongoing')
                                            <div class="d-grid gap-2 mb-3">
                                                {{-- CONVIDAR --}}
                                                <button class="btn btn-primary fw-bold py-2" data-bs-toggle="modal"
                                                    data-bs-target="#inviteParticipantModal">
                                                    <i class="bi bi-envelope-plus me-2"></i>Convidar
                                                </button>

                                                {{-- ADICIONAR (Só Owner) --}}
                                                @if($isOwner)
                                                    <button class="btn btn-outline-primary fw-bold py-2" data-bs-toggle="modal"
                                                        data-bs-target="#addParticipantModal">
                                                        <i class="bi bi-person-plus me-2"></i>Adicionar
                                                    </button>
                                                @endif
                                            </div>
                                        @endif

                                    @endif

                                    {{-- CENÁRIO A: UTILIZADOR JÁ TEM STATUS (Inscrito/Pendente/Pagamento) --}}
                                    @if($status)
                                        @if($status === 'confirmed')
                                            <div
                                                class="alert alert-success text-center mb-3 border-0 bg-success bg-opacity-10 text-success fw-bold">
                                                <i class="bi bi-check-circle-fill me-1"></i> Confirmado
                                            </div>
                                            @if(!$isOwner)
                                                <form action="{{ route('events.leave', $event->id) }}" method="POST">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-link text-danger text-decoration-none w-100 small"
                                                        onclick="return confirm('Sair do evento?')">
                                                        Sair do Evento
                                                    </button>
                                                </form>
                                            @else
                                                <div class="text-center text-muted small mt-2">
                                                    <i class="bi bi-star-fill text-warning me-1"></i> És o organizador deste evento.
                                                </div>
                                            @endif

                                        @elseif($status === 'pending')
                                            <div
                                                class="alert alert-warning text-center mb-3 border-0 bg-warning bg-opacity-10 text-warning fw-bold">
                                                <i class="bi bi-hourglass-split me-1"></i> Aguarda Aprovação
                                            </div>
                                            <form action="{{ route('events.leave', $event->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-secondary w-100 rounded-pill btn-sm">Cancelar
                                                    Pedido</button>
                                            </form>

                                        @elseif($status === 'awaiting_payment')
                                            <div class="alert alert-info text-center mb-2 border-0 bg-info bg-opacity-10 text-info fw-bold">
                                                <i class="bi bi-check-circle me-1"></i> Candidatura Aceite!
                                            </div>
                                            @can('purchaseTicket', $event)
                                                <a href="{{ route('events.checkout', $event->id) }}"
                                                    class="btn btn-success w-100 fw-bold py-3 rounded-pill shadow-sm hover-scale mb-2">
                                                    <i class="bi bi-credit-card me-2"></i>Pagar ({{ $event->price }} €)
                                                </a>
                                            @endcan
                                        @endif

                                        {{-- CENÁRIO B: UTILIZADOR NÃO INSCRITO --}}
                                    @else

                                        {{-- B1. Evento Terminado --}}
                                        @if($event->status === 'finished')
                                            <div class="text-center py-3">
                                                <button class="btn btn-secondary w-100 disabled" disabled>
                                                    <i class="bi bi-flag-fill me-2"></i> Evento Terminado
                                                </button>
                                                <small class="text-muted mt-2 d-block">O evento já ocorreu.</small>
                                            </div>

                                            {{-- B2. Evento Ativo --}}
                                        @else
                                            @if($event->requires_approval)
                                                <form action="{{ route('events.join', $event->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-primary w-100 fw-bold py-3 rounded-pill shadow-sm hover-scale">
                                                        {{ $event->hasValidTicket(Auth::id()) ? 'Re-candidatar (Tenho Bilhete)' : 'Candidatar-me' }}
                                                        @if($event->price > 0 && !$event->hasValidTicket(Auth::id()))
                                                            <span class="fw-normal opacity-75">({{ $event->price }} €)</span>
                                                        @endif
                                                    </button>
                                                </form>
                                                <div class="text-center mt-2">
                                                    <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Requer aprovação</small>
                                                </div>
                                            @else
                                                {{-- Entrada Direta ou Compra --}}
                                                @if($event->price > 0 && !$event->hasValidTicket(Auth::id()) && Auth::user()->can('purchaseTicket', $event))
                                                    <a href="{{ route('events.checkout', $event->id) }}"
                                                        class="btn btn-success w-100 fw-bold py-3 rounded-pill shadow-sm hover-scale">
                                                        <i class="bi bi-ticket-perforated-fill me-2"></i>Comprar Bilhete ({{ $event->price }} €)
                                                    </a>
                                                @else
                                                    <form action="{{ route('events.join', $event->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-primary w-100 fw-bold py-3 rounded-pill shadow-sm hover-scale">
                                                            @if($event->hasValidTicket(Auth::id()) && $event->price > 0)
                                                                <i class="bi bi-ticket-fill me-2"></i>Entrar (Bilhete Existente)
                                                            @else
                                                                Juntar-me ao Evento
                                                            @endif
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        @endif
                                    @endif

                                @endif {{-- Fim do check Cancelado --}}

                            @else
                                {{-- GUEST --}}
                                <div class="text-center">
                                    @if($event->status === 'cancelled')
                                        <p class="mb-3 text-danger fw-bold">Evento Cancelado</p>
                                        <button class="btn btn-secondary w-100 rounded-pill" disabled>Inscrições Fechadas</button>
                                    @elseif($event->status === 'finished')
                                        <p class="mb-3 text-muted fw-bold">Evento Terminado</p>
                                        <button class="btn btn-secondary w-100 rounded-pill" disabled>Inscrições Fechadas</button>
                                    @else
                                        <p class="mb-3 text-muted">Queres participar?</p>
                                        <a href="{{ route('login') }}" class="btn btn-primary w-100 rounded-pill">Fazer Login</a>
                                    @endif
                                </div>
                            @endauth
                        </div>
                    </div>

                    {{-- CARD DE DETALHES --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Detalhes</h5>

                            {{-- Organizador --}}
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light p-2 rounded-circle me-3 text-primary"><i
                                        class="bi bi-person-circle fs-5"></i></div>
                                <div>
                                    <small class="text-muted d-block text-uppercase"
                                        style="font-size: 0.7rem;">Organizador</small>
                                    <span class="fw-semibold">{{ $event->creator->name ?? 'N/A' }}</span>
                                </div>
                            </div>

                            {{-- Preço --}}
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light p-2 rounded-circle me-3 text-success"><i class="bi bi-tag fs-5"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block text-uppercase"
                                        style="font-size: 0.7rem;">Preço</small>
                                    @if($event->price > 0)
                                        <span class="fw-semibold">{{ $event->price }} €</span>
                                    @else
                                        <span class="badge bg-success bg-opacity-10 text-success">Gratuito</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Capacidade --}}
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light p-2 rounded-circle me-3 text-warning"><i class="bi bi-people fs-5"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block text-uppercase"
                                        style="font-size: 0.7rem;">Capacidade</small>
                                    <span class="fw-semibold">{{ $event->capacity }} pessoas</span>
                                </div>
                            </div>

                            {{-- Visibilidade --}}
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light p-2 rounded-circle me-3 text-info"><i class="bi bi-globe fs-5"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block text-uppercase"
                                        style="font-size: 0.7rem;">Visibilidade</small>
                                    <span
                                        class="fw-semibold text-capitalize">{{ $event->visibility === 'public' ? 'Público' : 'Privado' }}</span>
                                </div>
                            </div>

                            {{-- ESTADO DO EVENTO--}}
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light p-2 rounded-circle me-3 text-secondary"><i
                                        class="bi bi-info-circle fs-5"></i></div>
                                <div>
                                    <small class="text-muted d-block text-uppercase"
                                        style="font-size: 0.7rem;">Estado</small>
                                    @if($event->status === 'cancelled')
                                        <span class="badge bg-danger">Cancelado</span>
                                    @elseif($event->status === 'scheduled')
                                        <span class="badge bg-success">Agendado</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($event->status) }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Tipo de Inscrição --}}
                            <div class="d-flex align-items-center">
                                @if($event->requires_approval)
                                    <div class="bg-light p-2 rounded-circle me-3 text-danger"><i
                                            class="bi bi-shield-lock fs-5"></i></div>
                                    <div>
                                        <small class="text-muted d-block text-uppercase"
                                            style="font-size: 0.7rem;">Inscrição</small>
                                        <span class="fw-semibold text-danger">Requer Aprovação</span>
                                    </div>
                                @else
                                    <div class="bg-light p-2 rounded-circle me-3 text-secondary"><i
                                            class="bi bi-door-open fs-5"></i></div>
                                    <div>
                                        <small class="text-muted d-block text-uppercase"
                                            style="font-size: 0.7rem;">Inscrição</small>
                                        <span class="fw-semibold text-dark">Automática</span>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>

                    {{-- CARD DE FICHEIROS --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">

                            {{-- Cabeçalho com Contador --}}
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold mb-0">Ficheiros Partilhados</h5>
                                <span class="badge bg-primary rounded-pill">{{ $event->files->count() }}</span>
                            </div>

                            @if($event->files->isEmpty())
                                <p class="text-muted small text-center py-2">
                                    Ainda não há ficheiros.
                                </p>
                            @else
                                {{-- Lista de Ícones --}}
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    @foreach($event->files->take(10) as $file)
                                        <a href="{{ $file->getUrl() }}" target="_blank" class="text-decoration-none"
                                            data-bs-toggle="tooltip" title="{{ $file->name }}">

                                            @if($file->isImage())
                                                <img src="{{ $file->getUrl() }}" alt="{{ $file->name }}"
                                                    class="border border-2 border-white shadow-sm object-fit-cover rounded-3"
                                                    style="width: 40px; height: 40px;">
                                            @else
                                                <div class="d-flex align-items-center justify-content-center bg-light border shadow-sm rounded-3 text-secondary"
                                                    style="width: 40px; height: 40px;">
                                                    <i class="bi bi-file-earmark-text small"></i>
                                                </div>
                                            @endif

                                        </a>
                                    @endforeach
                                    @if($event->files->count() > 10)
                                        <div class="bg-light border d-flex align-items-center justify-content-center text-muted small fw-bold rounded-3"
                                            style="width: 40px; height: 40px;">
                                            +{{ $event->files->count() - 10 }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                            {{-- Botão Ver Todos --}}
                            <a href="{{ route('events.files', $event->id) }}" class="btn btn-light btn-sm w-100 text-muted">
                                Ver Todos
                            </a>
                        </div>
                    </div>

                    {{-- CARD PARTICIPANTES --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            @php $confirmedAttendees = $event->attendees->where('pivot.status', 'confirmed'); @endphp
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold mb-0">Participantes</h5>
                                <span class="badge bg-primary rounded-pill">{{ $confirmedAttendees->count() }}</span>
                            </div>

                            @if($confirmedAttendees->isEmpty())
                                <p class="text-muted small text-center py-2">Sê o primeiro a participar!</p>
                            @else
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    @foreach($confirmedAttendees->take(10) as $attendee)
                                        <a href="{{ route('users.show', $attendee->id) }}" data-bs-toggle="tooltip"
                                            title="{{ $attendee->name }}">
                                            <img src="{{ $attendee->getProfileImage() }}" alt="Foto de {{ $attendee->name }}"
                                                class="rounded-circle border border-2 border-white shadow-sm attendee-avatar object-fit-cover"
                                                width="40" height="40">
                                        </a>
                                    @endforeach
                                    @if($confirmedAttendees->count() > 10)
                                        <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-muted small fw-bold"
                                            style="width: 40px; height: 40px;">
                                            +{{ $confirmedAttendees->count() - 10 }}
                                        </div>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-light btn-sm w-100 text-muted" data-bs-toggle="modal"
                                    data-bs-target="#attendeesModal">
                                    Ver Todos
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- AÇÕES DE ADMIN / OWNER --}}
                    @if(Auth::check())
                        <div class="d-grid gap-2">

                            {{-- SÓ MOSTRAR EDIÇÃO SE NÃO CANCELADO --}}
                            @if($event->status !== 'cancelled')
                                @can('createPoll', $event)
                                    <button class="btn btn-outline-dark btn-sm rounded-pill" data-bs-toggle="modal"
                                        data-bs-target="#createPollModal">
                                        <i class="bi bi-bar-chart-fill me-1"></i> Criar Votação
                                    </button>
                                @endcan

                                @can('update', $event)
                                    <a href="{{ route('events.edit', $event->id) }}"
                                        class="btn btn-outline-success btn-sm rounded-pill">
                                        <i class="bi bi-pencil-fill me-1"></i> Editar Evento
                                    </a>
                                @endcan
                            @endif

                            {{-- BOTÃO DE CANCELAR --}}
                            @can('cancel', $event)
                                <form action="{{ route('events.cancel', $event->id) }}" method="POST" class="w-100"
                                    onsubmit="return confirm('ATENÇÃO: Tens a certeza que queres CANCELAR este evento? Isto irá bloquear novas inscrições.');">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-danger btn-sm w-100 rounded-pill">
                                        <i class="bi bi-x-octagon-fill me-1"></i> Cancelar Evento
                                    </button>
                                </form>
                            @endcan

                            @can('delete', $event)
                                <form action="{{ route('events.destroy', ['id' => $event->id]) }}" method="POST"
                                    onsubmit="return confirm('Tens a certeza?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger btn-sm w-100 text-decoration-none">
                                        Apagar Permanentemente
                                    </button>
                                </form>
                            @endcan

                            @can('create', [App\Models\Report::class, $event])
                                <button type="button" class="btn btn-link text-muted btn-sm text-decoration-none mt-2"
                                    data-bs-toggle="modal" data-bs-target="#reportEventModal">
                                    <i class="bi bi-flag me-1"></i> Reportar Evento
                                </button>
                            @endcan
                        </div>
                    @endif

                </div>
            </div> {{-- FIM COLUNA DIREITA --}}

        </div>
    </div>


    {{-- POP UPS--}}

    {{-- 1. POOL POP UP --}}
    @can('createPoll', $event)
        <div class="modal fade" id="createPollModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Criar Votação</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="pollForm" action="{{ route('poll.store', $event->id) }}" method="POST">
                            @csrf
                            <label class="form-label fw-bold small text-uppercase">Pergunta</label>
                            <input class="form-control mb-3 bg-light" type="text" name="content"
                                placeholder="Ex: Onde vamos jantar?" required>

                            <label class="form-label fw-bold small text-uppercase">Opções</label>
                            <div id="options-container">
                                <div class="input-group mb-2">
                                    <input class="form-control" type="text" name="options[]" placeholder="Opção 1" required>
                                </div>
                                <div class="input-group mb-2">
                                    <input class="form-control" type="text" name="options[]" placeholder="Opção 2" required>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary mt-2 add-option-btn"><i
                                    class="bi bi-plus"></i> Mais Opção</button>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary rounded-pill">Publicar Votação</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endcan

    {{-- 2. ATENDEES POP UP--}}
    <div class="modal fade" id="attendeesModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Lista de Participantes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-column gap-2">
                        @forelse($event->attendees->where('pivot.status', 'confirmed') as $attendee)
                            <div id="attendee-row-{{ $attendee->id }}"
                                class="d-flex align-items-center p-2 rounded-3 hover-bg-light">
                                {{-- Refatoração Imagem --}}
                                <img src="{{ $attendee->getProfileImage() }}" alt="Foto de {{ $attendee->name }}" class="rounded-circle me-3 object-fit-cover"
                                    width="45" height="45">
                                <div class="flex-grow-1">
                                    <a href="{{ route('users.show', $attendee->id) }}"
                                        class="fw-bold text-dark text-decoration-none">{{ $attendee->name }}</a>

                                    <div class="text-muted small">Membro desde
                                        {{ $attendee->pivot->joined_at ? \Carbon\Carbon::parse($attendee->pivot->joined_at)->format('Y') : '-' }}
                                    </div>
                                </div>
                                @can('removeAttendee', $event)
                                    @if($attendee->id !== Auth::id())
                                        <form
                                            action="{{ route('events.attendee.remove', ['event' => $event->id, 'user' => $attendee->id]) }}"
                                            method="POST" onsubmit="return handleKick(event, {{ $attendee->id }})">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger rounded-circle"
                                                title="Remover">
                                                <i class="bi bi-person-x-fill"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                            </div>
                        @empty
                            <p class="text-center text-muted">Sem participantes ainda.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. REPORT EVENT POP UP --}}
    @auth
        <div class="modal fade" id="reportEventModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content shadow">
                    <form method="POST" action="{{ route('events.report', $event->id) }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Reportar Evento</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Motivo</label>
                            <select name="reason" class="form-select mb-3" required>
                                <option value="" selected disabled>Seleciona o motivo...</option>
                                <option value="spam">Spam</option>
                                <option value="fraud">Fraude</option>
                                <option value="inappropriate">Inapropriado</option>
                                <option value="misleading">Enganoso</option>
                                <option value="other">Outro</option>
                            </select>
                            <textarea name="details" class="form-control" rows="3" placeholder="Detalhes..."></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Reportar Evento</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- 4. REPORT COMMENT POP UP --}}
        <div class="modal fade" id="reportCommentModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content shadow">
                    <div class="modal-header">
                        <h5 class="modal-title">Reportar Comentário</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="reportCommentForm" method="POST" action="#">
                        @csrf
                        <div class="modal-body">
                            <div class="alert alert-light border mb-3">
                                <small class="text-muted"><i class="bi bi-info-circle"></i> Estás a reportar um comentário
                                    específico.</small>
                            </div>

                            <label class="form-label fw-bold">Qual é o problema?</label>
                            <select name="reason" class="form-select mb-3" required>
                                <option value="" selected disabled>Seleciona o motivo...</option>
                                <option value="spam">Spam</option>
                                <option value="fraud">Fraude</option>
                                <option value="inappropriate">Inapropriado</option>
                                <option value="misleading">Enganoso</option>
                                <option value="other">Outro</option>
                            </select>

                            <label class="form-label fw-bold">Detalhes (Opcional)</label>
                            <textarea name="details" class="form-control" rows="4"
                                placeholder="Explica porque é que este comentário deve ser removido..."></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Enviar Reporte</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endauth

    {{-- 5. INVITE POP UP --}}
    <div class="modal fade" id="inviteParticipantModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Enviar Convite</h5><button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('events.invite', $event->id) }}" method="POST">
                        @csrf
                        <div class="input-group mb-3">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 ps-0"
                                placeholder="email@exemplo.com" required>
                        </div>
                        <div class="d-grid"><button type="submit" class="btn btn-primary rounded-pill">Enviar</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- 6. ADDUSER POP UP --}}
    <div class="modal fade" id="addParticipantModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Adicionar Manualmente</h5><button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('events.addUser', $event->id) }}" method="POST">
                        @csrf
                        <div class="input-group mb-3">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-person-plus"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 ps-0"
                                placeholder="email@utilizador.com" required>
                        </div>
                        <div class="d-grid"><button type="submit"
                                class="btn btn-warning text-white rounded-pill">Adicionar</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- 7. MESSAGE POP UP --}}
    @if(Auth::check() && $event->creator_id === Auth::id())
        <div class="modal fade" id="createMessageModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Novo Comunicado</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('events.message.store', $event->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Título (Opcional)</label>
                                <input type="text" name="subject" class="form-control bg-light"
                                    placeholder="Ex: Alteração de Horário">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-uppercase text-muted">Mensagem</label>
                                <textarea name="content" class="form-control bg-light" rows="4" required
                                    placeholder="Escreve aqui o aviso para todos os participantes..."></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-warning text-dark fw-bold rounded-pill">Publicar
                                    Aviso</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection

@push('scripts')

    @if($event->latitude && $event->longitude)
        <script>
            window.eventLocationData = {
                lat: {{ $event->latitude }},
                lng: {{ $event->longitude }},
                title: {!! json_encode($event->title) !!}
            };
        </script>

        <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&loading=async" async
            defer></script>
    @endif

    <script>
        const commentReportRoute = "{{ route('comments.report', ':id') }}";
    </script>

    <script src="{{ asset('js/event_poll.js') }}"></script>

@endpush