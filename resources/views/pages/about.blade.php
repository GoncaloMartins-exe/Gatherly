@extends('layouts.app')

@section('title', 'Sobre Nós - Gatherly')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        
        {{-- Título --}}
        <div class="text-center mb-5">
            <h1 class="fw-bold display-5 mb-3">Sobre o Gatherly</h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">
                Conectamos pessoas através de momentos inesquecíveis. A plataforma simples e moderna para gestão de eventos.
            </p>
        </div>

        {{-- O Projeto --}}
        <div class="card border-0 shadow-sm rounded-4 mb-5">
            <div class="card-body p-5">
                <div class="row align-items-center g-5">
                    <div class="col-md-6">
                        <h3 class="fw-bold mb-3">A Nossa Missão</h3>
                        <p class="text-secondary mb-4">
                            O Gatherly nasceu com um objetivo simples: eliminar a complexidade da organização de eventos. 
                            Seja um evento de voluntariado ou um grande workshop corporativo, acreditamos que a tecnologia 
                            deve facilitar o encontro.
                        </p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Gestão simples de participantes</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Votações em tempo real</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Comunicação centralizada</li>
                        </ul>
                    </div>
                    <div class="col-md-6 text-center">
                        <div class="bg-light rounded-4 p-5 d-inline-block">
                            <i class="bi bi-people-fill display-1 text-dark opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECÇÃO DE CONTACTOS --}}
        <div class="bg-light rounded-4 p-5 mb-5 shadow-sm">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h3 class="fw-bold mb-3">Fala Connosco</h3>
                    <p class="text-secondary mb-4">
                        Tens alguma dúvida, sugestão ou encontraste um erro? A nossa equipa está aqui para ajudar.
                        Entra em contacto connosco através dos canais abaixo.
                    </p>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-white p-3 rounded-circle shadow-sm me-3 text-primary">
                            <i class="bi bi-envelope-fill fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Email</small>
                            <div class="fw-bold">help@gatherly.app</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-white p-3 rounded-circle shadow-sm me-3 text-primary">
                            <i class="bi bi-telephone-fill fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Telefone</small>
                            <div class="fw-bold">+351 22 508 1400</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="bg-white p-3 rounded-circle shadow-sm me-3 text-primary">
                            <i class="bi bi-geo-alt-fill fs-5"></i>
                        </div>
                        <div>
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Morada</small>
                            <div class="fw-bold">Rua Dr. Roberto Frias, Porto (FEUP)</div>
                        </div>
                    </div>
                </div>

                {{-- Logo  --}}
                <div class="col-md-6 d-flex align-items-center justify-content-center mt-4 mt-md-0">
                    <div class="bg-white p-5 rounded-4 shadow-sm">
                        <img src="{{ asset('images/Logotipo Gatherly1.png') }}" 
                             alt="Gatherly Logo" 
                             class="img-fluid" 
                             style="max-height: 150px; width: auto;">
                    </div>
                </div>
            </div>
        </div>

        {{-- Os Criadores --}}
        <div class="mb-5">
            <h3 class="fw-bold text-center mb-4">Quem Somos:</h3>
            <div class="row g-4 justify-content-center">
                
                {{-- João Pedro Sousa --}}
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100 text-center py-4 rounded-4 hover-shadow transition-all">
                        <div class="card-body">
                            <div class="mb-3">
                                <img src="https://ui-avatars.com/api/?name=Joao+Pedro&background=random&size=128" 
                                     class="rounded-circle shadow-sm" width="80" height="80" alt="Pedro">
                            </div>
                            <h5 class="fw-bold fs-6">João Pedro Sousa</h5>
                            <p class="text-muted small mb-3">Developer</p>
                            <div class="d-flex justify-content-center gap-2 text-muted">
                                <a href="#" class="text-dark"><i class="bi bi-github"></i></a>
                                <a href="#" class="text-dark"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pedro Miguel Marques --}}
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100 text-center py-4 rounded-4 hover-shadow transition-all">
                        <div class="card-body">
                            <div class="mb-3">
                                <img src="https://ui-avatars.com/api/?name=Pedro+Marques&background=random&size=128" 
                                     class="rounded-circle shadow-sm" width="80" height="80" alt="Pedro">
                            </div>
                            <h5 class="fw-bold fs-6">Pedro Marques</h5>
                            <p class="text-muted small mb-3">Developer</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-dark"><i class="bi bi-github"></i></a>
                                <a href="#" class="text-dark"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Henrique Vilarinho --}}
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100 text-center py-4 rounded-4 hover-shadow transition-all">
                        <div class="card-body">
                            <div class="mb-3">
                                <img src="https://ui-avatars.com/api/?name=Henrique+Vilarinho&background=random&size=128" 
                                     class="rounded-circle shadow-sm" width="80" height="80" alt="Henrique">
                            </div>
                            <h5 class="fw-bold fs-6">Henrique Vilarinho</h5>
                            <p class="text-muted small mb-3">Developer</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-dark"><i class="bi bi-github"></i></a>
                                <a href="#" class="text-dark"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Gonçalo Martins --}}
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100 text-center py-4 rounded-4 hover-shadow transition-all">
                        <div class="card-body">
                            <div class="mb-3">
                                <img src="https://ui-avatars.com/api/?name=Goncalo+Martins&background=random&size=128"
                                     class="rounded-circle shadow-sm" width="80" height="80" alt="Gonçalo">
                            </div>
                            <h5 class="fw-bold fs-6">Gonçalo Martins</h5>
                            <p class="text-muted small mb-3">Developer</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-dark"><i class="bi bi-github"></i></a>
                                <a href="#" class="text-dark"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Contexto Académico --}}
        <div class="text-center text-muted small mt-5">
            <p>
                Este website foi desenvolvido no âmbito da Unidade Curricular de 
                <strong>Laboratório de Bases de Dados e Aplicações Web (LBAW)</strong><br>
                Licenciatura em Engenharia Informática e Computação - FEUP, 2025/2026.
            </p>
        </div>

    </div>
</div>
@endsection