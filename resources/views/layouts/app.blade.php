<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    {{-- Meta Tags para AJAX e Pusher --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- ID do Utilizador para o canal privado do Pusher --}}
    @auth
        <meta name="user-id" content="{{ Auth::id() }}">
    @endauth

    <title>@yield('title', config('app.name', 'Gatherly'))</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logotipo Gatherly1.png') }}">

    {{-- ADICIONAR BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Estilos Extra para a Navbar --}}

    @stack('styles')

    {{-- Script Principal --}}
    @vite(['resources/js/app.js']) 
    @stack('scripts')
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3">
        <div class="container">

            {{-- LOGO --}}
            <a class="navbar-brand d-flex align-items-center me-4" href="{{ route('home') }}">
                <img src="{{ asset('images/Logotipo Gatherly1.png') }}" alt="Gatherly Logo" width="40" height="40"
                    class="d-inline-block me-2" style="object-fit: contain;">
                <span class="fw-bold text-dark tracking-tight" style="font-size: 1.25rem;">Gatherly</span>
            </a>

            {{-- Toggle Mobile --}}
            <button class="navbar-toggler border-0 p-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">

                {{-- BARRA DE PESQUISA --}}
                <form class="d-flex position-relative my-3 my-lg-0 me-auto" style="width: 100%; max-width: 380px;"
                    onsubmit="return false;">
                    <div class="input-group search-container rounded-pill bg-light border border-transparent overflow-hidden"
                        style="transition: all 0.3s;">
                        <span class="input-group-text bg-transparent border-0 ps-3 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input class="form-control border-0 bg-transparent ps-1 py-2 search-input-custom" type="search"
                            id="search-input" placeholder="Procurar eventos, categorias..." aria-label="Search"
                            autocomplete="off" style="font-size: 0.95rem;">
                    </div>

                    <div id="search-results"
                        class="list-group position-absolute w-100 shadow-lg rounded-4 mt-2 border-0 overflow-hidden"
                        style="top: 100%; z-index: 1050; display: none;">
                    </div>
                </form>

                {{-- MENU DIREITO --}}
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-flex align-items-center gap-3">

                    @guest
                        <li class="nav-item">
                            <a class="nav-link fw-semibold text-secondary" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" href="{{ route('register') }}">
                                Começar
                            </a>
                        </li>
                    @endguest

                    @auth
                        {{-- Links de Navegação --}}
                        <li class="nav-item">
                            <a class="nav-link fw-semibold {{ request()->routeIs('events.index') ? 'text-primary' : 'text-secondary' }}"
                                href="{{ route('events.index') }}">Explorar</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link fw-semibold {{ request()->routeIs('events.my') ? 'text-primary' : 'text-secondary' }}"
                                href="{{ route('events.my') }}">Meus Eventos</a>
                        </li>

                        {{-- Botão Criar Evento --}}
                        @can('create', App\Models\Event::class)
                            <li class="nav-item ms-lg-2">
                                <a class="btn btn-primary rounded-pill px-3 fw-bold d-flex align-items-center gap-2 shadow-sm hover-scale"
                                    href="{{ route('events.create') }}">
                                    <i class="bi bi-plus-lg"></i>
                                    <span class="d-none d-xl-inline">Criar Evento</span>
                                </a>
                            </li>
                        @endcan

                        {{-- Notificações (COM IDS PARA PUSHER) --}}
                        <li class="nav-item ms-lg-1">
                            <a class="nav-link position-relative p-2 text-secondary hover-primary"
                                href="{{ route('notifications.index') }}">
                                <i class="bi bi-bell fs-5"></i>

                                {{-- Container do Badge --}}
                                <span id="notification-badge-container" 
                                      class="position-absolute top-0 start-100 translate-middle" 
                                      style="{{ Auth::user()->unread_notifications_count > 0 ? '' : 'display: none;' }}">
                                    
                                    <span id="notification-badge-count" 
                                          class="badge rounded-pill bg-danger border border-light shadow-sm"
                                          style="font-size: 0.65rem; padding: 0.35em 0.5em;">
                                        {{ Auth::user()->unread_notifications_count > 99 ? '99+' : Auth::user()->unread_notifications_count }}
                                    </span>
                                    
                                    <span class="visually-hidden">novas notificações</span>
                                </span>
                            </a>
                        </li>

                        {{-- DROPDOWN DE PERFIL --}}
                        @can('admin.view')
                            <li class="nav-item">
                                <a class="btn btn-outline-danger rounded-pill btn-sm fw-bold" href="{{ route('admin.users') }}">
                                    Admin
                                </a>
                            </li>
                        @endcan

                        <li class="nav-item dropdown ms-lg-2">
                            <a class="nav-link p-0 d-flex align-items-center gap-2" href="#" id="navbarDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">

                                <img class="rounded-circle shadow-sm object-fit-cover"
                                    src="{{ Auth::user()->getProfileImage() }}" alt="Avatar" width="42" height="42">
                                <i class="bi bi-chevron-down small text-muted" style="font-size: 0.7rem;"></i>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2 p-2"
                                aria-labelledby="navbarDropdown" style="min-width: 200px;">
                                <li class="px-3 py-2 border-bottom mb-2">
                                    <span class="d-block fw-bold text-dark">{{ Auth::user()->name }}</span>
                                    <span class="d-block small text-muted text-truncate">{{ Auth::user()->email }}</span>
                                </li>

                                <li>
                                    <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2"
                                        href="{{ route('profile.show') }}">
                                        <i class="bi bi-person text-secondary"></i> O meu Perfil
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-2 opacity-50">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 text-danger hover-bg-danger-light">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>

    {{-- CONTEÚDO --}}
    <section id="content" class="container mt-4 mb-5 flex-grow-1">
        @yield('content')
    </section>

    {{-- JAVASCRIPT DO BOOTSTRAP --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    {{-- Scripts Antigos --}}
    <script src="{{ asset('js/search.js') }}" defer></script>
    
    {{-- Scripts Específicos das Páginas --}}
    @stack('scripts')
    
    {{-- Script de Notificações em Tempo Real --}}
    @auth
        @vite('resources/js/notifications.js')
    @endauth

    {{-- FOOTER --}}
    <footer class="mt-auto bg-white border-top pt-5 pb-4">
        <div class="container">
            <div class="row gy-4 justify-content-between align-items-center">
                <div class="col-md-5 text-center text-md-start">
                    <a href="{{ route('home') }}"
                        class="d-flex align-items-center justify-content-center justify-content-md-start mb-2 link-dark text-decoration-none">
                        <img src="{{ asset('images/Logotipo Gatherly1.png') }}" alt="Gatherly Logo" width="30"
                            height="30" class="d-inline-block align-text-top me-2" style="object-fit: contain;">
                        <span class="fs-5 fw-bold">Gatherly</span>
                    </a>
                    <p class="text-muted small mb-0">
                        A plataforma simples e colaborativa para gerir os teus eventos.
                    </p>
                </div>
                <div class="col-md-5 text-center text-md-end">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item mx-3">
                            <a href="{{ route('features') }}"
                                class="text-decoration-none text-muted fw-semibold small footer-link">Funcionalidades</a>
                        </li>
                        <li class="list-inline-item mx-3">
                            <a href="{{ route('about') }}"
                                class="text-decoration-none text-muted fw-semibold small footer-link">Sobre Nós</a>
                        </li>
                        <li class="list-inline-item mx-3">
                            <a href="{{ route('faq') }}" class="text-decoration-none text-muted fw-semibold small footer-link">FAQ</a>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 text-muted opacity-10">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <span class="text-muted small" style="font-size: 0.75rem;">© {{ date('Y') }} Gatherly. Todos os
                        direitos reservados.</span>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <span class="text-muted small fst-italic" style="font-size: 0.75rem;">Feito por estudantes da FEUP
                        (LBAW).</span>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>