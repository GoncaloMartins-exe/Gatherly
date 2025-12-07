<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-t">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Gatherly'))</title>

    {{-- ADICIONAR BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @stack('styles')

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light" style="padding: 1rem 1.5rem;">
        <div class="container-fluid">

            {{-- Título à Esquerda --}}
            <a class="navbar-brand" href="{{ route('home') }}">
                <strong>Gatherly</strong>
            </a>

            {{-- Botão para mobile --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Links e Conteúdo --}}
            <div class="collapse navbar-collapse" id="navbarMain">

                {{-- BARRA DE PESQUISA --}}
                <form class="d-flex mx-auto position-relative my-2 my-lg-0" style="width: 100%; max-width: 400px;"
                    onsubmit="return false;">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input class="form-control border-start-0 ps-0" type="search" id="search-input"
                            placeholder="Procurar eventos..." aria-label="Search" autocomplete="off">
                    </div>

                    <div id="search-results" class="list-group position-absolute w-100 shadow mt-1"
                        style="top: 100%; z-index: 1050; display: none;">
                    </div>
                </form>

                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-flex align-items-center" style="gap: 1rem;">

                    @guest
                        <li class="nav-item">
                            <a class="btn btn-outline-primary" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary" href="{{ route('register') }}">Register</a>
                        </li>
                    @endguest

                    @auth
                        {{-- Botão Admin --}}
                        @can('admin.view')
                            <li class="nav-item">
                                <a class="btn btn-danger w-100" href="{{ route('admin.users') }}">
                                    Painel Admin
                                </a>
                            </li>
                        @endcan

                        {{-- Criar Evento --}}
                        <li class="nav-item">
                            <a class="btn btn-success" href="{{ route('events.create') }}">+ Criar Evento</a>
                        </li>

                        {{-- Links de Navegação --}}
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="{{ route('events.index') }}">Eventos</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="{{ route('events.my') }}">Meus Eventos</a>
                        </li>

                        {{-- Notificações --}}
                        <li class="nav-item">
                            <a class="nav-link fw-bold position-relative d-inline-flex align-items-center"
                                href="{{ route('notifications.index') }}">
                                Notificações
                                @auth
                                    @if(Auth::user()->unread_notifications_count > 0)
                                        <span class="badge bg-danger rounded-pill ms-2" id="navbar-badge"
                                            style="font-size: 0.7rem;">
                                            {{ Auth::user()->unread_notifications_count }}
                                            <span class="visually-hidden">novas notificações</span>
                                        </span>
                                    @endif
                                @endauth
                            </a>
                        </li>

                        {{-- DROPDOWN DE PERFIL --}}
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="navbarDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{-- Nome --}}
                                <span class="fw-bold d-none d-md-block">{{ Auth::user()->name }}</span>

                                {{-- Foto --}}
                                <img class="rounded-circle border" src="{{ Auth::user()->getProfileImage() }}" alt="Avatar"
                                    width="40" height="40" style="object-fit: cover;">
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="navbarDropdown">
                                {{-- O meu Perfil --}}
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2"
                                        href="{{ route('profile.show') }}">
                                        <i class="bi bi-person"></i> O meu Perfil
                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                {{-- Logout --}}
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="dropdown-item d-flex align-items-center gap-2 text-danger">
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

    {{-- O conteúdo da página --}}
    <section id="content" class="container mt-4">
        @yield('content')
    </section>

    {{-- JAVASCRIPT DO BOOTSTRAP --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="{{ asset('js/search.js') }}" defer></script>
    @stack('scripts')


    <footer class="py-4 mt-auto bg-white border-top">
        <div class="container text-center">
            <span class="text-muted small">© 2025 Gatherly. Todos os direitos reservados.</span>
            <div class="mt-2">
                <a href="{{ route('about') }}" class="text-decoration-none text-muted small mx-2">About Us</a>
            </div>
        </div>
    </footer>
</body>

</html>