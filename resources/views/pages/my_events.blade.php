@extends('layouts.app')

@section('title', 'Meus Eventos - Gatherly')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Meus Eventos</h2>
        <a href="{{ route('events.create') }}" class="btn btn-primary">
            + Novo Evento
        </a>
    </div>

    <ul class="nav nav-tabs mb-4" id="myEventsTab" role="tablist">
        {{-- Participados --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="attending-tab" data-bs-toggle="tab" data-bs-target="#attending" type="button" role="tab" aria-controls="attending" aria-selected="true">
                A Participar <span class="badge bg-secondary ms-1">{{ $attendedEvents->count() }}</span>
            </button>
        </li>
        {{-- Criados --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="created-tab" data-bs-toggle="tab" data-bs-target="#created" type="button" role="tab" aria-controls="created" aria-selected="false">
                Organizados por Mim <span class="badge bg-secondary ms-1">{{ $createdEvents->count() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="myEventsTabContent">
        
        {{-- Eventos participados --}}
        <div class="tab-pane fade show active" id="attending" role="tabpanel" aria-labelledby="attending-tab">
            <div class="row g-3">
                @forelse ($attendedEvents as $event)
                    <div class="col-12 col-md-6 col-lg-4">
                        <x-event_card :event="$event" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <p class="text-muted mb-3">Ainda não participas em nenhum evento.</p>
                            <a href="{{ route('home') }}" class="btn btn-outline-primary">
                                Procurar eventos
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Eventos criados --}}
        <div class="tab-pane fade" id="created" role="tabpanel" aria-labelledby="created-tab">
            <div class="row g-3">
                @forelse ($createdEvents as $event)
                    <div class="col-12 col-md-6 col-lg-4">
                        <x-event_card :event="$event" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <p class="text-muted mb-3">Ainda não criaste nenhum evento.</p>
                            <a href="{{ route('events.create') }}" class="btn btn-outline-primary">
                                Criar o meu primeiro evento
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
        
    </div>
@endsection