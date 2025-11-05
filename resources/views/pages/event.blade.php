@extends('layouts.app')

{{-- O $event->title vem do Controller (compact('event')) --}}
@section('title', $event->title . ' - Gatherly')

@section('content')
    <section class="container">
        
        {{-- Título do Evento --}}
        <h2>{{ $event->title }}</h2>

        {{-- Informações do Evento (Datas, Localização) --}}
        <p>
            <strong>Quando:</strong> {{ $event->start_date->format('d/m/Y H:i') }}
            até {{ $event->end_date->format('d/m/Y H:i') }}
        </p>
        <p>
            <strong>Onde:</strong> {{ $event->location }}
        </p>
        
        <hr>

        {{-- Descrição do Evento --}}
        <h3>Descrição</h3>
        <p>{{ $event->description }}</p>

        <hr>

        {{-- Detalhes (Criador, Preço, etc.) --}}
        <p>
            <strong>Organizado por:</strong> {{ $event->creator->name ?? 'Utilizador Desconhecido' }} <br>
            <strong>Capacidade:</strong> {{ $event->capacity }} pessoas <br>
            <strong>Preço:</strong> {{ $event->price > 0 ? $event->price . ' €' : 'Gratuito' }} <br>
            <strong>Visibilidade:</strong> {{ $event->visibility }}
        </p>

        {{-- Secção de Comentários (A implementar) --}}
        <hr>
        <h3>Comentários (A implementar)</h3>
        <p>...</p>

    </section>
@endsection