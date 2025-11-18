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

            {{-- Container dos links --}}
            <div class="collapse navbar-collapse" id="navbarMain">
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
                        {{-- Criar Evento --}}
                        <li class="nav-item">
                            <a class="btn btn-primary" href="{{ route('events.create') }}">+ Criar Evento</a>
                        </li>

                        {{-- Meus Evetnos --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('events.my') }}">Meus Eventos</a>
                        </li>

                        {{-- Logout --}}
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('logout') }}">Logout</a>
                        </li>

                        {{-- Perfil--}}
                        <li class="nav-item">
                            <a href="{{ route('profile.show') }}" class="nav-link d-flex align-items-center profile-link"
                                style="text-decoration: none;">
                                <span>{{ Auth::user()->name }}</span>
                                <img class="rounded-circle ms-2"
                                    src="{{ Auth::user()->profile_picture ?? 'https://placehold.co/40x40/666/fff?text=' . strtoupper(substr(Auth::user()->name, 0, 1)) }}"
                                    alt="Foto de Perfil" width="40" height="40" style="object-fit: cover;">
                            </a>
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

    {{-- ADICIONAR O JAVASCRIPT DO BOOTSTRAP --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>

</html>