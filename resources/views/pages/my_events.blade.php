@extends('layouts.app')

@section('title', 'Meus Eventos - Gatherly')

@section('content')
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
            <button class="nav-link active text-dark" id="attending-tab" data-bs-toggle="tab" data-bs-target="#attending" type="button" role="tab">
                Vou Participar 
                <span class="badge bg-secondary ms-1">{{ $attendedEvents->count() }}</span>
            </button>
        </li>
        {{-- Aba 2 --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="created-tab" data-bs-toggle="tab" data-bs-target="#created" type="button" role="tab">
                Organizados por Mim 
                <span class="badge bg-secondary ms-1">{{ $createdEvents->count() }}</span>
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

                            {{-- BADGE DE STATUS  --}}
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
                    <div class="col-12 col-md-6 col-lg-6">
                        
                        <x-event_card :event="$event" />

                        {{-- GESTÃO DE PEDIDOS --}}
                        @php
                            $pendingUsers = $event->attendees()->wherePivot('status', 'pending')->get();
                        @endphp

                        @if($pendingUsers->count() > 0)
                            <div class="card mt-2 border-warning shadow-sm">
                                <div class="card-header bg-warning bg-opacity-10 border-warning d-flex justify-content-between align-items-center">
                                    <span class="text-dark fw-bold small">
                                        🔔 {{ $pendingUsers->count() }} Pedido(s) de Entrada
                                    </span>
                                </div>
                                <ul class="list-group list-group-flush">
                                    @foreach($pendingUsers as $user)
                                        <li class="list-group-item d-flex justify-content-between align-items-center p-2">
                                            {{-- Info do User --}}
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $user->getProfileImage() }}" 
                                                     class="rounded-circle me-2" width="32" height="32" style="object-fit: cover;">
                                                <span class="small fw-bold">{{ $user->name }}</span>
                                            </div>

                                            {{-- Botões--}}
                                            <div class="d-flex gap-1">
                                                {{-- ACEITAR --}}
                                                <form action="{{ route('events.attendee.accept', ['event' => $event->id, 'user' => $user->id]) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-success" title="Aceitar">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                </form>

                                                {{-- REJEITAR --}}
                                                <form action="{{ route('events.attendee.reject', ['event' => $event->id, 'user' => $user->id]) }}" method="POST">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Rejeitar">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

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
        
    </div>
@endsection