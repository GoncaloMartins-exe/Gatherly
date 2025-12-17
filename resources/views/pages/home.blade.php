@extends('layouts.app')

@section('title', 'Home - Gatherly')

@section('content')
    
    {{-- HERO SECTION--}}
    <div class="p-5 mb-5 bg-light rounded-3 shadow-sm text-center text-md-start">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1 class="display-5 fw-bold mb-3">Junta-te. Colabora. Organiza.</h1>
                    <p class="col-md-10 fs-4 text-muted mb-4">
                        O Gatherly é a plataforma mais simples para gerir os teus eventos. 
                        Desde pequenos encontros a grandes conferências, tudo num só lugar.
                    </p>
                    <div class="d-flex gap-3 justify-content-center justify-content-md-start">
                        <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg px-4">Explorar Eventos</a>
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg px-4">Criar Conta</a>
                        @endguest
                        @auth
                             <a href="{{ route('events.create') }}" class="btn btn-outline-secondary btn-lg px-4">Criar Evento</a>
                        @endauth
                    </div>
                </div>
                {{-- Imagem --}}
                <div class="col-md-5 d-none d-md-block text-center">
                    <img src="{{ asset('images/Logotipo_Gatherly1.png') }}" 
                         alt="Gatherly Logo" 
                         class="img-fluid" 
                         style="max-height: 300px; width: auto;">
                </div>
            </div>
        </div>
    </div>

    {{-- SECÇÃO DE DESTAQUES --}}
    <div class="row g-4 py-4 row-cols-1 row-cols-lg-3 text-center border-bottom mb-5">
        <div class="col">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-gradient text-white fs-2 mb-3 rounded-circle" style="width: 64px; height: 64px;">
                📅
            </div>
            <h3 class="fs-4">Gestão Simples</h3>
            <p class="text-muted">Cria eventos e gere participantes com facilidade.</p>
        </div>
        <div class="col">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-gradient text-white fs-2 mb-3 rounded-circle" style="width: 64px; height: 64px;">
                🗳️
            </div>
            <h3 class="fs-4">Votações</h3>
            <p class="text-muted">Deixa a tua comunidade decidir os detalhes com sondagens interativas.</p>
        </div>
        <div class="col">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-gradient text-white fs-2 mb-3 rounded-circle" style="width: 64px; height: 64px;">
                🔒
            </div>
            <h3 class="fs-4">Privacidade</h3>
            <p class="text-muted">Eventos públicos ou privados só para os teus convidados.</p>
        </div>
    </div>

    {{-- SECÇÃO: PRÓXIMOS EVENTOS --}}
    <section class="container mb-5">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="mb-0">Próximos Eventos</h2>
            </div>
            <a href="{{ route('events.index') }}" class="text-decoration-none fw-bold">
                Ver todos <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($events as $event)
                <div class="col-12 col-md-6 col-lg-4">
                    <x-event_card :event="$event" />
                </div> 
            @empty
                <div class="col-12 text-center py-5 bg-light rounded">
                    <p class="text-muted mb-0">Não existem eventos públicos agendados de momento.</p>
                </div>
            @endforelse
        </div> 
    </section>

@endsection