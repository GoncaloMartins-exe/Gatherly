@extends('layouts.app')

{{-- Definir o título da página (opcional) --}}
@section('title', 'Home - Gatherly')

@section('content')
    <section class="container">
        <h2>Bem-vindo ao Gatherly!</h2>

        @auth
            <p>Olá, {{ Auth::user()->name }}. Estás autenticado.</p>
            
            {{-- Aqui poderíamos mostrar os "Meus Eventos" ou um feed --}}
            
        @endauth

        @guest
            <p>Vês esta página como convidado.</p>
            <p>Por favor, faz <a href="{{ route('login') }}">Login</a> ou <a href="{{ route('register') }}">Regista-te</a> para criar e gerir os teus eventos.</p>
        @endguest
        
        <hr>
        
        <h3>Eventos Públicos (A implementar)</h3>
        <p>Aqui, futuramente, irá aparecer a lista de eventos públicos...</p>
        
    </section>
@endsection