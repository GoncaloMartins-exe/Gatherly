@extends('layouts.app')

@section('title', 'Home - Gatherly')

@section('content')

    {{-- HERO SECTION --}}
    <div class="container py-4">
        <div class="p-5 mb-5 bg-light rounded-4 shadow-sm text-center text-md-start position-relative overflow-hidden">
            <div class="row align-items-center g-5">

                {{-- Texto --}}
                <div class="col-md-7 position-relative z-1">
                    <h1 class="display-4 fw-bold mb-3 ls-1 text-dark">
                        Junta-te. <span class="text-secondary">Colabora.</span> Organiza.
                    </h1>
                    <p class="col-md-11 fs-5 text-secondary mb-4" style="line-height: 1.6;">
                        O Gatherly é a plataforma mais simples para gerir os teus eventos.
                        Desde pequenos encontros a grandes conferências, tudo num só lugar.
                    </p>
                    <div class="d-flex gap-3 justify-content-center justify-content-md-start flex-wrap">
                        <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg px-4 rounded-pill shadow-sm">
                            Explorar Eventos
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-outline-dark btn-lg px-4 rounded-pill">
                                Criar Conta
                            </a>
                        @endguest
                        @auth
                            <a href="{{ route('events.create') }}" class="btn btn-outline-dark btn-lg px-4 rounded-pill">
                                <i class="bi bi-plus-lg me-1"></i> Criar Evento
                            </a>
                        @endauth
                    </div>
                </div>

                {{-- Imagem --}}
                <div class="col-md-5 text-center d-none d-md-block">
                    <img src="{{ asset('images/Logotipo_Gatherly1.png') }}" alt="Gatherly Logo" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    {{-- SECÇÃO DE DESTAQUES --}}
    <div class="container mb-5">
        <div class="row g-4 py-4 row-cols-1 row-cols-lg-3 text-center">

            {{-- Feature 1 --}}
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-scale p-4">
                    <div class="card-body">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light text-primary fs-2 mb-3 rounded-circle border"
                            style="width: 70px; height: 70px;">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <h3 class="fs-4 fw-bold">Gestão Simples</h3>
                        <p class="text-muted mb-0">Cria eventos, define capacidades e gere a lista de participantes com
                            facilidade e rapidez.</p>
                    </div>
                </div>
            </div>

            {{-- Feature 2 --}}
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-scale p-4">
                    <div class="card-body">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light text-primary fs-2 mb-3 rounded-circle border"
                            style="width: 70px; height: 70px;">
                            <i class="bi bi-bar-chart-steps"></i>
                        </div>
                        <h3 class="fs-4 fw-bold">Votações</h3>
                        <p class="text-muted mb-0">Não sabes onde jantar? Deixa a tua comunidade decidir os detalhes com
                            sondagens interativas.</p>
                    </div>
                </div>
            </div>

            {{-- Feature 3 --}}
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4 hover-scale p-4">
                    <div class="card-body">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light text-primary fs-2 mb-3 rounded-circle border"
                            style="width: 70px; height: 70px;">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <h3 class="fs-4 fw-bold">Privacidade</h3>
                        <p class="text-muted mb-0">Eventos públicos para todos ou privados, protegidos e exclusivos apenas
                            para os teus convidados.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- SECÇÃO: PRÓXIMOS EVENTOS --}}
    <section class="container mb-5">
        <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-2">
            <div>
                <h2 class="mb-0 fw-bold ls-1 text-dark">Próximos Eventos</h2>
                <small class="text-muted">Descobre o que está a acontecer perto de ti</small>
            </div>
            <a href="{{ route('events.index') }}" class="btn btn-link text-decoration-none fw-bold text-primary">
                Ver todos <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($events as $event)
                <div class="col-12 col-md-6 col-lg-4">
                    {{-- Usa o componente de cartão que já estilizámos --}}
                    <x-event_card :event="$event" />
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 bg-light rounded-4 border border-dashed">
                        <i class="bi bi-calendar-x fs-1 text-muted mb-3 d-block"></i>
                        <h5 class="fw-bold text-secondary">Sem eventos agendados</h5>
                        <p class="text-muted mb-0">Não existem eventos públicos agendados de momento.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

@endsection