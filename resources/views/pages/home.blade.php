@extends('layouts.app')

@section('title', 'Home - Gatherly')

@section('content')
    <section class="container">

        <h2>Bem-vindo ao Gatherly!</h2>
        @guest
            <p>Por favor, faz <a href="{{ route('login') }}">Login</a> ou <a href="{{ route('register') }}">Regista-te</a> para
                criar e gerir os teus eventos.</p>
        @endguest

        <hr>

        <h3>Eventos Públicos Agendados</h3>

        <div class="row g-3">
            @forelse ($events as $event)

                <div class="col-12 col-md-6 col-lg-4">
                    <x-event_card :event="$event" />
                </div> 

            @empty
                <div class="col-12">
                    <p>De momento, não existem eventos públicos agendados.</p>
                </div>
            @endforelse
        </div> 
    </section>
@endsection