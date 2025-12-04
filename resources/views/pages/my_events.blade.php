@extends('layouts.app')

@section('title', 'Meus Eventos - Gatherly')


@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Meus Eventos</h2>
        <a href="{{ route('events.create') }}" class="btn btn-success">
            + Novo Evento
        </a>
    </div>

    {{-- ABAS DE NAVEGAÇÃO --}}
    <ul class="nav nav-tabs mb-4" id="myEventsTab" role="tablist">
        {{-- Aba 1 --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark" id="attending-tab" data-bs-toggle="tab" data-bs-target="#attending"
                type="button" role="tab">
                Vou Participar
                <span class="badge bg-secondary ms-1">{{ $attendedEvents->count() }}</span>
            </button>
        </li>
        {{-- Aba 2 --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="created-tab" data-bs-toggle="tab" data-bs-target="#created" type="button"
                role="tab">
                Organizados por Mim
                <span class="badge bg-secondary ms-1">{{ $createdEvents->count() }}</span>
            </button>
        </li>
        {{-- Aba 3 --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="invited-tab" data-bs-toggle="tab" data-bs-target="#invited" type="button"
                role="tab">
                Convites Pendentes
                <span class="badge bg-secondary ms-1">{{ $invitedEvents->count() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="myEventsTabContent">

        <div class="tab-pane fade show active" id="attending" role="tabpanel">
            <div class="row g-4">
                @forelse ($attendedEvents as $event)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="position-relative h-100">

                            <x-event_card :event="$event" />

                            {{-- BADGE DE STATUS --}}
                            @if($event->membership->status === 'pending')
                                <span class="position-absolute top-0 start-0 m-2 badge bg-warning text-dark shadow-sm">
                                    ⏳ Pendente
                                </span>
                            @elseif($event->membership->status === 'confirmed')
                                <span class="position-absolute top-0 start-0 m-2 badge bg-success shadow-sm">
                                    ✅ Confirmado
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center text-muted">
                            Ainda não te candidataste a nenhum evento.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="tab-pane fade" id="created" role="tabpanel">
            <div class="row g-4">
                @forelse ($createdEvents as $event)
                    <div class="col-12 col-md-6 col-lg-4 d-flex flex-column">

                        <div class="flex-grow-1">
                            <x-event_card :event="$event" />
                        </div>

                        {{-- HUB DE GESTÃO DE PEDIDOS --}}
                        @php
                            $pendingUsers = $event->attendees()->wherePivot('status', 'pending')->get();
                        @endphp
                        <div id="pending-requests-card-{{ $event->id }}"
                            class="card mt-2 border-warning shadow-sm pending-hub-card"
                            style="{{ $pendingUsers->count() > 0 ? '' : 'display: none;' }}">

                            <div class="card-header bg-warning bg-opacity-10 border-warning py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-dark fw-bold small">
                                        🔔 <span class="pending-count-display">{{ $pendingUsers->count() }}</span> Pedido(s)
                                    </span>
                                    <span class="badge bg-warning text-dark" style="font-size: 0.7rem;">Ação Necessária</span>
                                </div>
                            </div>

                            <ul class="list-group list-group-flush">
                                @foreach($pendingUsers as $user)
                                    <li class="list-group-item d-flex justify-content-between align-items-center p-2 bg-light">

                                        {{-- Info do User --}}
                                        <div class="d-flex align-items-center text-truncate" style="max-width: 60%;">
                                            <img src="{{ $user->getProfileImage() }}"
                                                class="rounded-circle me-2 border border-white" width="24" height="24"
                                                style="object-fit: cover;">
                                            <span class="small fw-bold text-truncate"
                                                title="{{ $user->name }}">{{ $user->name }}</span>
                                        </div>

                                        {{-- Botões de Ação --}}
                                        <div class="d-flex gap-1">
                                            {{-- ACEITAR --}}
                                            <form
                                                action="{{ route('events.attendee.accept', ['event' => $event->id, 'user' => $user->id]) }}"
                                                method="POST" class="manage-request-form">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success py-0 px-2" title="Aceitar"
                                                    style="line-height: 1.8;">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>

                                            {{-- REJEITAR --}}
                                            <form
                                                action="{{ route('events.attendee.reject', ['event' => $event->id, 'user' => $user->id]) }}"
                                                method="POST" class="manage-request-form">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"
                                                    title="Rejeitar" style="line-height: 1.8;">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <p class="text-muted mb-3">Ainda não criaste nenhum evento.</p>
                            <a href="{{ route('events.create') }}" class="btn btn-success">
                                Criar o meu primeiro evento
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>


        <div class="tab-pane fade" id="invited" role="tabpanel">
            <div class="row g-4">

                @forelse ($invitedEvents as $invite)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-sm h-100 position-relative">

                            {{-- EVENT CARD --}}
                            <x-event_card :event="$invite->event" />

                            <div class="card mt-2 border-warning shadow-sm">
                                {{-- CARD HEADER --}}
                                <div class="card-header bg-warning bg-opacity-10 border-warning py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>
                                            ✉️ Aceitar convite?
                                        </span>

                                        <div class="d-flex gap-1">
                                            {{-- ACEITAR --}}
                                            <form action="{{ route('invites.accept', $invite->id) }}" method="POST">
                                                @csrf

                                                <button type="submit" class="btn btn-sm btn-success py-0 px-2" title="Aceitar"
                                                    style="line-height: 1.8;">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>

                                            {{-- RECUSAR --}}
                                            <form action="{{ route('invites.decline', $invite->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"
                                                    title="Rejeitar" style="line-height: 1.8;">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center text-muted">
                            Não tens convites pendentes.
                        </div>
                    </div>
                @endforelse

            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/my_events.js') }}"></script>
@endpush