@extends('layouts.app')

@section('title', $event->title . ' - Gatherly')

@section('content')

    {{-- Mensagem de Sucesso --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif


    <div class="row g-4">


        {{-- COLUNA ESQUERDA (Principal) --}}
        <div class="col-lg-8">

            {{-- Título do Evento --}}
            <h2 class="mb-3">{{ $event->title }}</h2>

            {{-- Card da Descrição --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title">Descrição</h5>
                    <p class="card-text" style="white-space: pre-wrap;">{{ $event->description }}</p>
                </div>
            </div>

            {{-- Card dos Comentários --}}
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title">Comentários</h5>
                    @auth
                        @php
                            $isConfirmedAttendee = $event->attendees()
                                ->where('user_id', Auth::id())
                                ->wherePivot('status', 'confirmed')
                                ->exists();
                        @endphp

                        @if($isConfirmedAttendee)
                            <form id="commentForm" action="{{ route('events.comments.store', $event->id) }}" method="POST">
                                @csrf
                                <div class="d-flex align-items-center">
                                    @php
                                        $user = Auth::user();
                                        $placeholder = 'https://placehold.co/40x40/666/fff?text=' . strtoupper(substr($user->name, 0, 1));
                                        $src = $user->profile_picture ? $user->profile_picture : $placeholder;
                                    @endphp

                                    <img src="{{ $src }}" alt="Foto" width="30" height="30" class="rounded-circle ms-2" style="object-fit: cover;">

                                    <textarea id="commentBox"
                                            name="content"
                                            class="form-control ms-2"
                                            placeholder="Adicione um comentário"
                                            rows="1"
                                            style="border: none; box-shadow: none; outline: none; resize: none;"></textarea>
                                </div>

                                <div id="commentButtons" class="align-items-center justify-content-end gap-2 mt-3" style="display: none;">
                                    <button type="button"
                                            id="cancelarBtn"
                                            class="btn btn-sm"
                                            style="background: transparent; border: none; transition: background 0.2s;">
                                        Cancelar
                                    </button>

                                    <button type="submit"
                                            id="comentarBtn"
                                            class="btn btn-sm"
                                            disabled
                                            style="background: #ccc; color: white; transition: background 0.2s;">
                                        Comentar
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-info">
                                Apenas participantes confirmados podem comentar neste evento.
                            </div>
                        @endif
                    @else
                        <p class="text-muted">
                            <a href="{{ route('login') }}">Inicie sessão</a> para comentar.
                        </p>
                    @endauth

                    <hr class="my-4">

                    {{-- Lista de Comentários --}}
                    <div id="commentsList">
                        @forelse($event->comments()->with('user')->orderBy('created_at', 'desc')->get() as $comment)
                            <div class="d-flex mb-3">
                                @php
                                    $commenterPic = $comment->user 
                                        ? ($comment->user->profile_picture ?: 'https://placehold.co/40x40/666/fff?text=' . strtoupper(substr($comment->user->name, 0, 1)))
                                        : 'https://placehold.co/40x40/666/fff?text=U';
                                @endphp
                                
                                <img src="{{ $commenterPic }}" 
                                    alt="Foto" 
                                    width="40" 
                                    height="40" 
                                    class="rounded-circle me-3" 
                                    style="object-fit: cover;">
                                
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-1">
                                        <strong class="me-2">{{ $comment->user->name ?? 'Utilizador removido' }}</strong>
                                        <small class="text-muted">{{ $comment->created_at->locale('pt')->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0" style="white-space: pre-wrap;">{{ $comment->content }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center">Ainda não há comentários. Seja o primeiro a comentar!</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <script>
                const textarea = document.getElementById('commentBox');
                const btns = document.getElementById('commentButtons');
                const comentarBtn = document.getElementById('comentarBtn');
                const cancelarBtn = document.getElementById('cancelarBtn');

                if (textarea && btns && comentarBtn && cancelarBtn) {
                    btns.style.display = 'none';

                    textarea.addEventListener('focus', () => {
                        btns.style.display = 'flex';
                    });

                    textarea.addEventListener('input', () => {
                        const hasText = textarea.value.trim().length > 0;

                        if (hasText) {
                            comentarBtn.disabled = false;
                            comentarBtn.style.background = '#007bff';
                            comentarBtn.style.cursor = 'pointer';

                            comentarBtn.onmouseover = () => comentarBtn.style.background = '#339dff';
                            comentarBtn.onmouseout  = () => comentarBtn.style.background = '#007bff';
                        } else {
                            comentarBtn.disabled = true;
                            comentarBtn.style.background = '#ccc';
                            comentarBtn.style.cursor = 'not-allowed';
                            comentarBtn.onmouseover = null;
                            comentarBtn.onmouseout  = null;
                        }
                    });

                    cancelarBtn.addEventListener('click', () => {
                        textarea.value = '';
                        comentarBtn.disabled = true;
                        comentarBtn.style.background = '#ccc';
                        btns.style.display = 'none';
                        textarea.blur();
                    });
                }
            </script>
        </div>

        {{-- COLUNA DIREITA (Sidebar) --}}
        <div class="col-lg-4">

            {{-- Detalhes do Evento --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">Detalhes do Evento</h5>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <strong>Organizador:</strong>
                            <span>{{ $event->creator->name ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <strong>Preço:</strong>
                            <span>{{ $event->price > 0 ? $event->price . ' €' : 'Gratuito' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <strong>Capacidade:</strong>
                            <span>{{ $event->capacity }} pessoas</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <strong>Visibilidade:</strong>
                            <span class="text-capitalize">{{ $event->visibility }}</span>
                        </li>
                    </ul>

                    <hr class="my-3">

                    <h6 class="text-muted">Quando</h6>
                    <p class="mb-2">{{ $event->start_date->format('d/m/Y, \à\s H:i') }}</p>

                    <h6 class="text-muted">Onde</h6>
                    <p>{{ $event->location }}</p>

                    {{-- BOTÕES JOIN/LEAVE --}}
                    <div class="d-grid mt-4">
                        @auth
                            @if($event->attendees->contains(Auth::user()))
                                <form action="{{ route('events.leave', $event->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100">Sair do Evento</button>
                                </form>
                            @else
                                <form action="{{ route('events.join', $event->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary w-100">Juntar-me ao Evento</button>
                                </form>
                            @endif
                        @endauth

                        @guest
                            <a href="{{ route('login') }}" class="btn btn-primary">Faz Login para Participar</a>
                        @endguest
                    </div>

                    {{-- Botões de Owner --}}
                    @can('createPoll', $event)
                        <div class="d-grid mt-3 gap-2">
                            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#createPollModal">
                                Criar Votação
                            </button>
                    @endcan

                    @can('delete', $event)
                            <form action="{{ route('events.destroy', ['id' => $event->id]) }}" method="POST"
                                onsubmit="return confirm('Tens a certeza?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">Eliminar</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>

            {{-- Participantes --}}
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">
                        Participantes
                        <span class="badge bg-secondary float-end">{{ $event->attendees->count() }}</span>
                    </h5>

                    @if($event->attendees->isEmpty())
                        <p class="text-muted small">Sê o primeiro a participar!</p>
                    @else
                        <div class="d-flex flex-column gap-3">
                            @foreach($event->attendees->take(5) as $attendee)
                                <div class="d-flex align-items-center">
                                    <img src="{{ $attendee->getProfileImage() }}"
                                        alt="{{ $attendee->name }}" class="rounded-circle me-2" width="40" height="40"
                                        style="object-fit: cover;">
                                    <div>
                                        <span class="fw-bold d-block" style="font-size: 0.9rem;">{{ $attendee->name }}</span>
                                        <small class="text-muted">Confirmado</small>
                                    </div>
                                </div>
                            @endforeach


                            <div class="text-center pt-2 border-top">
                                <button type="button" class="btn btn-link btn-sm text-decoration-none" data-bs-toggle="modal" data-bs-target="#attendeesModal">
                                    Ver todos
                                </button>
                            </div>

                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- POP UP DE CRIAÇÃO DE VOTAÇÃO --}}
        @can('createPoll', $event)
            <div class="modal fade" id="createPollModal" tabindex="-1" aria-labelledby="createPollModalLabel"
                aria-hidden="true">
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

                    {{-- Header --}}
                    <div class="modal-header">
                        <h5 class="modal-title" id="attendeesModalLabel">Participantes do Evento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="list-group list-group-flush">
                            @foreach($event->attendees as $attendee)
                                <div class="list-group-item d-flex align-items-center px-0">
                                    {{-- Foto de Perfil --}}
                                    <img src="{{ $attendee->getProfileImage() }}" 
                                         alt="{{ $attendee->name }}" 
                                         class="rounded-circle me-3" 
                                         width="40" 
                                         height="40"
                                         style="object-fit: cover;">
                                         
                                    <div>
                                        <span class="fw-bold d-block">{{ $attendee->name }}</span>
                                        <small class="text-muted">
                                            {{-- Quando entrou no evento --}}
                                            Entrou em {{ $attendee->membership->joined_at ? \Carbon\Carbon::parse($attendee->membership->joined_at)->format('d/m/Y') : 'N/A' }}
                                        </small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Footer--}}
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>
            </div>
        </div>
        </div>

        <script>
            function addOption() {
                const container = document.getElementById('options-container');

                const div = document.createElement('div');
                div.classList.add('input-group', 'mb-2');
                div.innerHTML = `
                    <input class="form-control" type="text" name="options[]" required>
                    <button type="button" class="btn btn-danger remove-option">X</button>
                `;
                container.appendChild(div);
            }

            // Remove option dynamically
            document.addEventListener('click', function(e) {
                if(e.target.classList.contains('remove-option')) {
                    const container = document.getElementById('options-container');
                    // Only remove if more than 2 options exist
                    if(container.querySelectorAll('.input-group').length > 2){
                        e.target.parentElement.remove();
                    } else {
                        alert('A Votação precisa ter pelo menos 2 opções.');
                    }
                }
            });

            // Validate form before submit
            document.getElementById('pollForm').addEventListener('submit', function(e){
                const inputs = document.querySelectorAll('#options-container input');
                const filled = Array.from(inputs).filter(input => input.value.trim() !== '');
                if(filled.length < 2){
                    e.preventDefault();
                    alert('Por favor, insira pelo menos 2 opções não vazias.');
                }
            });
        </script>
    @endif


@endsection

@push('scripts')
    <script src="{{ asset('js/event_poll.js') }}"></script>
@endpush