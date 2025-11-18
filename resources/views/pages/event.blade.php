@extends('layouts.app')

{{-- O $event->title vem do Controller --}}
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
                    <h5 class="card-title">Comentários (A implementar)</h5>
                    <p class="card-text">...</p>
                </div>
            </div>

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

                    {{-- LÓGICA DOS BOTÕES JOIN/LEAVE --}}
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

                    {{-- Botões de Admin --}}
                    @if(Auth::id() == $event->creator_id)
                        <div class="d-grid mt-3 gap-2">
                            <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#createPollModal">
                                Criar Votação
                            </button>
                            <form action="{{ route('events.destroy', ['id' => $event->id]) }}" method="POST"
                                onsubmit="return confirm('Tens a certeza?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">Eliminar</button>
                            </form>
                        </div>
                    @endif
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
                                    <img src="{{ $attendee->profile_picture ?? 'https://placehold.co/40x40/666/fff?text=' . strtoupper(substr($attendee->name, 0, 1)) }}"
                                        alt="{{ $attendee->name }}" class="rounded-circle me-2" width="40" height="40"
                                        style="object-fit: cover;">
                                    <div>
                                        {{-- Link para o perfil do user --}}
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

        @if(Auth::id() == $event->creator_id)
            <div class="modal fade" id="createPollModal" tabindex="-1" aria-labelledby="createPollModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="createPollModalLabel">Criar Enquete</h5>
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

                                <button type="button" class="btn btn-secondary mt-2" onclick="addOption()">Adicionar
                                    Opção</button>

                                <div class="mt-4 text-end">
                                    <button type="submit" class="btn btn-success">Criar Votação</button>
                                </div>

                            </form>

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

                document.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-option')) {
                        const container = document.getElementById('options-container');
                        if (container.querySelectorAll('.input-group').length > 2) {
                            e.target.parentElement.remove();
                        } else {
                            alert('A votação precisa ter pelo menos 2 opções.');
                        }
                    }
                });

                document.getElementById('pollForm').addEventListener('submit', function (e) {
                    const inputs = document.querySelectorAll('#options-container input');
                    const filled = Array.from(inputs).filter(input => input.value.trim() !== '');
                    if (filled.length < 2) {
                        e.preventDefault();
                        alert('Por favor, insira pelo menos 2 opções não vazias.');
                    }
                });
            </script>
        @endif

        {{-- POP UP DE PARTICIPANTES --}}
        <div class="modal fade" id="attendeesModal" tabindex="-1" aria-labelledby="attendeesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"> {{-- 'scrollable' permite scroll se a
                lista for longa --}}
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
                                    <img src="{{ $attendee->profile_picture ?? 'https://placehold.co/40x40/666/fff?text=' . strtoupper(substr($attendee->name, 0, 1)) }}"
                                        alt="{{ $attendee->name }}" class="rounded-circle me-3" width="40" height="40"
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
@endsection