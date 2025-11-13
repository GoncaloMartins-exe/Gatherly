@extends('layouts.app')

@section('title', 'O Meu Perfil - Gatherly')

@section('content')
    <section class="container profile-page">

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <header class="profile-header">
            {{-- Imagem de Perfil --}}
            <img 
                src="{{ $user->profile_picture ?? 'https://placehold.co/150x150/666/fff?text=' . strtoupper(substr($user->name, 0, 1)) }}" 
                alt="Foto de Perfil de {{ $user->name }}" 
                class="profile-avatar"
                width="150" 
                height="150"
            >

            {{-- Nome e Botão de Editar --}}
            <div>
                <h2>{{ $user->name }}</h2>
                <p>Membro desde {{ $user->created_at->format('d/m/Y') }}</p>

                
                <a href="{{ route('profile.edit') }}" class="btn btn-secondary">Editar Perfil</a>
            </div>
        </header>

        <hr>

        {{-- Informação de Perfil --}}
        <div class="profile-details">
            <h3>Sobre Mim</h3>
            @if ($user->bio)
                <p>{{ $user->bio }}</p>
            @else
                <p><em>Este utilizador ainda não escreveu uma biografia.</em></p>
            @endif

            <h3>Email</h3>
            <p>{{ $user->email }}</p>

            {{-- Podemos adicionar aqui os eventos criados/participados --}}
        </div>

    </section>
@endsection