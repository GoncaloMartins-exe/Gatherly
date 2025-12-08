@extends('layouts.app')

@section('title', 'Funcionalidades - Gatherly')

@section('content')
<div class="container py-5">
    
    {{-- Cabeçalho da Página --}}
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-primary">O que podes fazer no Gatherly?</h1>
        <p class="lead text-muted">Ferramentas simples para organizar eventos memoráveis.</p>
    </div>

    {{-- Grelha de Features --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

        {{-- Gestão de Eventos --}}
        <div class="col">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                <div class="card-body text-center p-4">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-calendar-event fs-3"></i>
                    </div>
                    <h5 class="card-title fw-bold">Gestão de Eventos</h5>
                    <p class="card-text text-muted">Cria eventos em segundos. Define datas, localizações e gere todos os detalhes num único painel intuitivo.</p>
                </div>
            </div>
        </div>

        {{-- Privacidade --}}
        <div class="col">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                <div class="card-body text-center p-4">
                    <div class="feature-icon bg-success bg-opacity-10 text-success rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-shield-lock fs-3"></i>
                    </div>
                    <h5 class="card-title fw-bold">Público ou Privado</h5>
                    <p class="card-text text-muted">Tu controlas a audiência. Cria eventos abertos à comunidade ou festas privadas exclusivas apenas para convidados.</p>
                </div>
            </div>
        </div>

        {{-- Sondagens --}}
        <div class="col">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                <div class="card-body text-center p-4">
                    <div class="feature-icon bg-warning bg-opacity-10 text-warning rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-bar-chart-steps fs-3"></i>
                    </div>
                    <h5 class="card-title fw-bold">Sondagens Dinâmicas</h5>
                    <p class="card-text text-muted">Indeciso sobre a data ou o menu? Lança uma sondagem e deixa os teus participantes decidirem democraticamente.</p>
                </div>
            </div>
        </div>

        {{-- Partilha de Ficheiros --}}
        <div class="col">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                <div class="card-body text-center p-4">
                    <div class="feature-icon bg-info bg-opacity-10 text-info rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-file-earmark-arrow-down fs-3"></i>
                    </div>
                    <h5 class="card-title fw-bold">Partilha de Ficheiros</h5>
                    <p class="card-text text-muted">Partilha facilmente imagens, flyers, bilhetes ou menus diretamente na página do evento para todos acederem.</p>
                </div>
            </div>
        </div>

        {{-- Discussão --}}
        <div class="col">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                <div class="card-body text-center p-4">
                    <div class="feature-icon bg-danger bg-opacity-10 text-danger rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-chat-dots fs-3"></i>
                    </div>
                    <h5 class="card-title fw-bold">Comentários & Discussão</h5>
                    <p class="card-text text-muted">Mantém a conversa viva. Um mural de discussão dedicado para tirar dúvidas e criar entusiasmo antes do evento.</p>
                </div>
            </div>
        </div>

         {{-- Pesquisa --}}
         <div class="col">
            <div class="card h-100 border-0 shadow-sm hover-shadow transition">
                <div class="card-body text-center p-4">
                    <div class="feature-icon bg-secondary bg-opacity-10 text-secondary rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="bi bi-search fs-3"></i>
                    </div>
                    <h5 class="card-title fw-bold">Descoberta Fácil</h5>
                    <p class="card-text text-muted">O nosso sistema de pesquisa avançada permite-te encontrar eventos perto de ti ou sobre temas que adoras.</p>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-5">
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 rounded-pill shadow">Começar Agora</a>
    </div>
</div>
@endsection