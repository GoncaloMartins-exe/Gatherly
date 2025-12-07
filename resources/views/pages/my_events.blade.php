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
        <a href="{{ route('events.create') }}" class="btn btn-success rounded-pill fw-bold shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Novo Evento
        </a>
    </div>

    {{-- TABS DE NAVEGAÇÃO  --}}
    <ul class="nav nav-pills mb-4 gap-2" id="myEventsTab" role="tablist">
        
        {{-- Aba 1 --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill d-flex align-items-center" id="attending-tab" data-bs-toggle="pill" data-bs-target="#attending"
                type="button" role="tab">
                <i class="bi bi-calendar-check me-2"></i>
                Vou Participar
                <span class="badge bg-secondary ms-2 rounded-pill">{{ $attendedEvents->count() }}</span>
            </button>
        </li>

        {{-- Tab 2 --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill d-flex align-items-center" id="created-tab" data-bs-toggle="pill" data-bs-target="#created" type="button"
                role="tab">
                <i class="bi bi-person-workspace me-2"></i>
                Organizados
                <span class="badge bg-secondary ms-2 rounded-pill">{{ $createdEvents->count() }}</span>
            </button>
        </li>

        {{-- Tab 3--}}
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill d-flex align-items-center" id="invited-tab" data-bs-toggle="pill" data-bs-target="#invited" type="button"
                role="tab">
                <i class="bi bi-envelope me-2"></i>
                Convites
                @if($invitedEvents->count() > 0)
                    <span class="badge bg-danger ms-2 rounded-pill">{{ $invitedEvents->count() }}</span>
                @else
                    <span class="badge bg-secondary ms-2 rounded-pill">0</span>
                @endif
            </button>
        </li>

        {{-- Tab 4 --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill d-flex align-items-center" id="pills-tickets-tab" data-bs-toggle="pill"
                data-bs-target="#pills-tickets" type="button">
                <i class="bi bi-ticket-perforated me-2"></i>
                Bilhetes
                @if(isset($tickets) && $tickets->count() > 0)
                    <span class="badge bg-secondary ms-2 rounded-pill">{{ $tickets->count() }}</span>
                @endif
            </button>
        </li>
    </ul>

    {{-- TABS --}}
    <div class="tab-content" id="myEventsTabContent">

        {{-- VOU PARTICIPAR --}}
        <div class="tab-pane fade show active" id="attending" role="tabpanel">
            <div class="row g-4">
                @forelse ($attendedEvents as $event)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="position-relative h-100">
                            <x-event_card :event="$event" />

                            {{-- BADGE DE STATUS --}}
                            @if($event->status === 'cancelled')
                                <span class="position-absolute top-0 start-0 m-2 badge bg-danger shadow-sm border border-white">
                                    <i class="bi bi-x-circle-fill me-1"></i> Cancelado
                                </span>

                            @elseif($event->membership->status === 'pending')
                                <span class="position-absolute top-0 start-0 m-2 badge bg-warning text-dark shadow-sm border border-white">
                                    <i class="bi bi-hourglass-split me-1"></i> Pendente
                                </span>

                            @elseif($event->membership->status === 'confirmed')
                                <span class="position-absolute top-0 start-0 m-2 badge bg-success shadow-sm border border-white">
                                    <i class="bi bi-check-circle-fill me-1"></i> Confirmado
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 border rounded-4 bg-light">
                            <i class="bi bi-calendar-x display-4 text-muted mb-3 opacity-50"></i>
                            <p class="text-muted">Ainda não te candidataste a nenhum evento.</p>
                            <a href="{{ route('home') }}" class="btn btn-outline-primary rounded-pill btn-sm">Explorar Eventos</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ORGANIZADOS --}}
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
                            class="card mt-2 border-warning shadow-sm pending-hub-card rounded-4 overflow-hidden"
                            style="{{ $pendingUsers->count() > 0 ? '' : 'display: none;' }}">

                            <div class="card-header bg-warning bg-opacity-25 border-warning py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-dark fw-bold small">
                                        🔔 <span class="pending-count-display">{{ $pendingUsers->count() }}</span> Pedido(s)
                                    </span>
                                </div>
                            </div>

                            <ul class="list-group list-group-flush">
                                @foreach($pendingUsers as $user)
                                    <li class="list-group-item d-flex justify-content-between align-items-center p-2 bg-white">
                                        <div class="d-flex align-items-center text-truncate" style="max-width: 60%;">
                                            <img src="{{ $user->getProfileImage() }}"
                                                class="rounded-circle me-2 border" width="24" height="24"
                                                style="object-fit: cover;">
                                            <span class="small fw-bold text-truncate"
                                                title="{{ $user->name }}">{{ $user->name }}</span>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <form action="{{ route('events.attendee.accept', ['event' => $event->id, 'user' => $user->id]) }}"
                                                method="POST" class="manage-request-form">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success py-0 px-2 rounded-circle shadow-sm" title="Aceitar">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('events.attendee.reject', ['event' => $event->id, 'user' => $user->id]) }}"
                                                method="POST" class="manage-request-form">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-circle" title="Rejeitar">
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
                        <div class="text-center py-5 border rounded-4 bg-light">
                            <i class="bi bi-person-workspace display-4 text-muted mb-3 opacity-50"></i>
                            <p class="text-muted mb-3">Ainda não criaste nenhum evento.</p>
                            <a href="{{ route('events.create') }}" class="btn btn-dark rounded-pill">
                                Criar o meu primeiro evento
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- CONVITES --}}
        <div class="tab-pane fade" id="invited" role="tabpanel">
            <div class="row g-4">
                @forelse ($invitedEvents as $invite)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="h-100 position-relative">
                            <x-event_card :event="$invite->event" />

                            <div class="card mt-2 border-primary shadow-sm rounded-4 overflow-hidden">
                                <div class="card-header bg-primary text-white py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="fw-bold"><i class="bi bi-envelope-paper me-1"></i> Foste convidado!</small>
                                        <div class="d-flex gap-2">
                                            <form action="{{ route('invites.accept', $invite->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light text-success fw-bold py-0 px-2 rounded-pill shadow-sm">
                                                    Aceitar
                                                </button>
                                            </form>
                                            <form action="{{ route('invites.decline', $invite->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-light py-0 px-2 rounded-pill">
                                                    Recusar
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
                        <div class="text-center py-5 border rounded-4 bg-light">
                            <i class="bi bi-envelope-open display-4 text-muted mb-3 opacity-50"></i>
                            <p class="text-muted">Não tens convites pendentes.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- MEUS BILHETES --}}
        <div class="tab-pane fade" id="pills-tickets" role="tabpanel">
            @if(!isset($tickets) || $tickets->isEmpty())
                <div class="text-center py-5 border rounded-4 bg-light">
                    <i class="bi bi-ticket-detailed display-4 text-muted mb-3 opacity-50"></i>
                    <p class="h5 text-muted">Ainda não compraste bilhetes.</p>
                    <small class="text-muted">Procura eventos com bilheteira disponível.</small>
                </div>
            @else
                <div class="row g-4">
                    @foreach($tickets as $ticket)
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden ticket-card transition-hover">
                                <div class="bg-dark p-3 text-white d-flex justify-content-between align-items-center">
                                    <span class="badge bg-warning text-dark border border-dark">BILHETE #{{ $ticket->id }}</span>
                                    <small class="font-monospace">{{ \Carbon\Carbon::parse($ticket->purchase_date)->format('d/m/Y') }}</small>
                                </div>

                                <div class="card-body position-relative bg-white">
                                    <div class="position-absolute start-0 w-100 border-bottom border-2 border-secondary"
                                        style="top: 0; border-style: dashed !important; opacity: 0.2;"></div>

                                    <h5 class="card-title fw-bold mt-3 text-truncate">{{ $ticket->event->title }}</h5>
                                    
                                    <div class="text-muted small mb-3">
                                        <div class="mb-1"><i class="bi bi-geo-alt-fill me-2 text-danger"></i>{{ $ticket->event->location }}</div>
                                        <div><i class="bi bi-calendar-event me-2 text-primary"></i>{{ $ticket->event->start_date->format('d M Y, H:i') }}</div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-end mt-4 pt-3 border-top">
                                        <div>
                                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">Valor Pago</small>
                                            <span class="fw-bold fs-4 text-dark">{{ $ticket->event->price }} €</span>
                                        </div>
                                        <div class="text-center opacity-75">
                                            <i class="bi bi-qr-code-scan fs-1"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-light border-0 p-3">
                                    <a href="{{ route('events.show', $ticket->event->id) }}"
                                        class="btn btn-outline-dark btn-sm rounded-pill w-100 fw-bold">Ver Detalhes do Evento</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/my_events.js') }}"></script>
@endpush