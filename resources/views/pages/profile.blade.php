@extends('layouts.app')

@section('title', 'O Meu Perfil - Gatherly')

@section('content')

    {{-- Mensagem de Sucesso  --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="row align-items-center mb-4">
        
        {{-- Coluna da Imagem --}}
        <div class="col-md-auto">
            <img 
                src="{{ $user->getProfileImage() }}" 
                alt="Foto de Perfil de {{ $user->name }}" 
                class="rounded-circle shadow-sm mb-3 mb-md-0"
                width="150" 
                height="150"
                style="object-fit: cover;"
            >
        </div>

        {{-- Coluna do Nome e Botão --}}
        <div class="col-md">
            <h2>{{ $user->name }}</h2>
            <p class="text-muted">Membro desde {{ $user->created_at->format('d/m/Y') }}</p>
            
            @if(Auth::id() === $user->id)
                <a href="{{ route('profile.edit') }}" class="btn btn-primary">Editar Perfil</a>
            @endif

            @if(Auth::id() === $user->id)
            <a href="{{ route('profile.delete_account') }}" class="btn btn-danger">Eliminar Conta</a>
            @endif
        </div>
    </div>

    <hr class="my-4">

    <div class="row g-4">
        
        {{-- Coluna da Biografia --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">Sobre Mim</h5>
                    @if ($user->bio)
                        <p class="card-text" style="white-space: pre-wrap;">{{ $user->bio }}</p>
                    @else
                        <p class="card-text text-muted"><em>Este utilizador ainda não escreveu uma biografia.</em></p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Coluna dos Detalhes de Contacto --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">Detalhes</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item bg-transparent border-0 px-0"> 
                            <h6 class="text-muted">Email</h6>
                            <span>{{ $user->email }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- (Futuramente, adicionar aqui os eventos) --}}

    </div>

@endsection