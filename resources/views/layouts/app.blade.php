<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-t">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Gatherly'))</title>

        <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        @stack('styles')

        <script src="{{ asset('js/app.js') }}" defer></script>
        @stack('scripts')
    </head>
    <body>
        <main>
            <header>
                <h1><a href="{{ route('home') }}">Gatherly</a></h1>

                @guest
                    <a class="button" href="{{ route('login') }}"> Login </a>
                    <a class="button" href="{{ route('register') }}"> Register </a>
                @endguest

                @auth
                    <a class="button" href="{{ route('events.create') }}"> + Criar Evento </a>  
                    <a class="button" href="{{ route('logout') }}"> Logout </a>
                    <span>{{ Auth::user()->name }}</span>
                @endauth
            </header>

            <section id="content">
                @yield('content')
            </section>
        </main>
    </body>
</html>