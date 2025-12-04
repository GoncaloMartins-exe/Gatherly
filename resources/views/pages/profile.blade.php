@extends('layouts.app')

@section('title', 'Perfil de ' . $user->name . ' - Gatherly')
@section('content')
    <div class="container py-5">

        {{-- MENSAGEM DE SUCESSO --}}
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <div class="row g-4">

            {{-- COLUNA ESQUERDA: CARTÃO DE PERFIL --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 2rem; z-index: 1;">

                    <div class="card-body text-center pt-5 pb-4 position-relative">
                        {{-- Foto de Perfil --}}
                        <div class="position-relative d-inline-block mb-3">
                            <img src="{{ $user->getProfileImage() }}" alt="{{ $user->name }}"
                                class="rounded-circle shadow-sm" width="120" height="120" style="object-fit: cover;">
                        </div>

                        <h3 class="fw-bold mb-1">{{ $user->name }}</h3>
                        <p class="text-muted small mb-4">
                            <i class="bi bi-calendar3 me-1"></i> Membro desde {{ $user->created_at->format('M Y') }}
                        </p>

                        {{-- Botões de Ação --}}
                        @can('update', $user)
                            <div class="d-grid gap-2 col-10 mx-auto mb-4">
                                <a href="{{ route('profile.edit') }}"
                                    class="btn btn-outline-primary rounded-pill btn-sm fw-semibold">
                                    <i class="bi bi-pencil-square me-1"></i> Editar Perfil
                                </a>
                            </div>
                        @endcan

                        <hr class="opacity-10 mx-4">

                        {{-- Detalhes --}}
                        <div class="text-start px-3 mt-4">
                            <div class="mb-3">
                                <label class="text-uppercase text-muted fw-bold x-small"
                                    style="font-size: 0.75rem; letter-spacing: 1px;">Email</label>
                                <div class="d-flex align-items-center mt-1">
                                    <i class="bi bi-envelope text-primary me-2"></i>
                                    <span class="text-dark">{{ $user->email }}</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="text-uppercase text-muted fw-bold x-small"
                                    style="font-size: 0.75rem; letter-spacing: 1px;">Sobre Mim</label>
                                <div class="mt-1 text-secondary small">
                                    @if ($user->bio)
                                        {{ $user->bio }}
                                    @else
                                        <span class="fst-italic text-muted">Sem biografia definida.</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Botão Elimina --}}
                        @can('delete', $user)
                            <div class="mt-4 pt-2">
                                <a href="{{ route('profile.delete_account') }}"
                                    class="text-danger small text-decoration-none fw-semibold opacity-75 hover-opacity-100">
                                    <i class="bi bi-trash me-1"></i> Eliminar Conta
                                </a>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>

            {{-- COLUNA DIREITA: EVENTOS --}}
            <div class="col-lg-8">

                {{-- SECÇÃO 1: EVENTOS CRIADOS --}}
                <div class="mb-5">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h4 class="fw-bold text-dark m-0">
                            <i class="bi bi-people-fill me-2 text-primary"></i>Eventos Organizados
                        </h4>
                        @if($user->createdEvents()->count() > 0)
                            <span class="badge bg-danger rounded-pill shadow-sm">{{ $user->createdEvents()->count() }}</span>
                        @endif
                    </div>

                    @if($user->createdEvents->isEmpty())
                        <div class="card border-0 shadow-sm rounded-4 bg-light py-4 text-center">
                            <p class="text-muted mb-0">Este utilizador ainda não organizou eventos.</p>
                        </div>
                    @else
                        <div class="position-relative">

                            {{-- Botão Esquerda --}}
                            <button class="scroll-btn position-absolute start-0 top-50 translate-middle-y ms-1" 
                                onclick="scrollEvents('left')" id="btnLeft">
                                <i class="bi bi-chevron-left text-dark"></i>
                            </button>

                            {{-- Lista Horizontal  --}}
                            <div class="d-flex gap-3 scrolling-wrapper" id="eventsWrapper">
                                @foreach($user->createdEvents as $event)
                                    <div class="event-card-horizontal">
                                        <a href="{{ route('events.show', $event->id) }}" class="text-decoration-none">
                                            <div class="card h-100 border-0 shadow-sm rounded-4 event-card hover-scale">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <small class="text-primary fw-bold text-uppercase"
                                                            style="font-size: 0.7rem;">
                                                            {{ $event->start_date instanceof \DateTime ? $event->start_date->format('M d') : \Carbon\Carbon::parse($event->start_date)->format('M d') }}
                                                        </small>
                                                        <span class="badge bg-primary-subtle text-primary rounded-pill"
                                                            style="font-size: 0.65rem;">Owner</span>
                                                    </div>
                                                    <h6 class="card-title fw-bold text-dark text-truncate">{{ $event->title }}</h6>
                                                    <p class="card-text text-muted small text-truncate">
                                                        <i class="bi bi-geo-alt-fill me-1"></i> {{ $event->location }}
                                                    </p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Botão Direita  --}}
                            <button class="scroll-btn position-absolute end-0 top-50 translate-middle-y me-1"
                                onclick="scrollEvents('right')" id="btnRight">
                                <i class="bi bi-chevron-right text-dark"></i>
                            </button>
                        </div>
                    @endif
                </div>

                {{-- SECÇÃO 2: PARTICIPAÇÕES --}}
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h4 class="fw-bold text-dark m-0">
                            <i class="bi bi-calendar-check me-2 text-success"></i>Participações
                        </h4>
                    </div>

                    @php
                        $participations = $user->attendedEvents()
                            ->where('creator_id', '!=', $user->id)
                            ->where('visibility', 'public')
                            ->orderBy('start_date', 'desc')
                            ->get();
                    @endphp

                    @if($participations->isEmpty())
                        <div class="card border-0 shadow-sm rounded-4 bg-light py-4 text-center">
                            <p class="text-muted mb-0">Sem participações públicas recentes.</p>
                        </div>
                    @else
                        <div class="list-group rounded-4 shadow-sm border-0 overflow-hidden">
                            @foreach($participations as $event)
                                <a href="{{ route('events.show', $event->id) }}"
                                    class="list-group-item list-group-item-action border-0 border-bottom p-3 d-flex align-items-center">
                                    <div class="text-center me-3 border rounded-3 p-2 bg-light" style="min-width: 60px;">
                                        <div class="fw-bold text-dark small">
                                            {{ \Carbon\Carbon::parse($event->start_date)->format('d') }}</div>
                                        <div class="text-uppercase text-muted" style="font-size: 0.65rem;">
                                            {{ \Carbon\Carbon::parse($event->start_date)->format('M') }}</div>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <h6 class="mb-1 fw-bold text-dark text-truncate">{{ $event->title }}</h6>
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt me-1"></i> {{ $event->location }}
                                        </small>
                                    </div>
                                    <i class="bi bi-chevron-right text-muted ms-2"></i>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/profile.js') }}"></script>
@endpush