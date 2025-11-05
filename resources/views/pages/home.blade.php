@extends('layouts.app')

@section('title', 'Home - Gatherly')

@section('content')
    <section class="container">

        <h2>Bem-vindo ao Gatherly!</h2>
        @guest
            <p>Por favor, faz <a href="{{ route('login') }}">Login</a> ou <a href="{{ route('register') }}">Regista-te</a> para criar e gerir os teus eventos.</p>
        @endguest

        <hr>

        <h3>Eventos Públicos Agendados</h3>

        <div class="event-list">

            @forelse ($events as $event)

                <article class="event-card">

                    <h4>
                        <a href="{{ route('events.show', $event->id) }}">
                            {{ $event->title }}
                        </a>
                    </h4>

                    <p>
                        <strong>Data:</strong> {{ $event->start_date->format('d/m/Y H:i') }}
                    </p>
                    <p>
                        <strong>Local:</strong> {{ $event->location }}
                    </p>

                    <a class="button button-outline" href="{{ route('events.show', $event->id) }}">
                        Ver Detalhes
                    </a>
                </article>

            @empty
                <p>De momento, não existem eventos públicos agendados.</p>
            @endforelse

        </div>

    </section>
@endsection