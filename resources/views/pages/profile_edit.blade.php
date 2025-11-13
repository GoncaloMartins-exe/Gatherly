@extends('layouts.app')

@section('title', 'Editar Perfil - Gatherly')

@section('content')
    <section class="container">
        <h2>Editar Perfil</h2>

        {{-- Mostrar Erros de Validação  --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Ups!</strong> Algo correu mal com o teu formulário.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

      
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf  
            @method('PATCH') 

            {{-- Nome --}}
            <div class="mb-3">
                <label for="name" class="form-label">Nome</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    class="form-control"
                    value="{{ old('name', $user->name) }}" 
                    required
                >
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    class="form-control"
                    value="{{ $user->email }}"
                    disabled
                    readonly
                >
                <small class="form-text text-muted">O email não pode ser alterado.</small>
            </div>

            {{-- Biografia --}}
            <div class="mb-3">
                <label for="bio" class="form-label">Biografia (Opcional)</label>
                <textarea
                    id="bio"
                    name="bio"
                    class="form-control"
                    rows="5"
                >{{ old('bio', $user->bio) }}</textarea>
            </div>

            {{-- Foto de Perfil --}}
            <div class="mb-3">
                <label for="profile_picture" class="form-label">URL da Foto de Perfil</label>
                <input
                    id="profile_picture"
                    name="profile_picture"
                    type="url"
                    class="form-control"
                    value="{{ old('profile_picture', $user->profile_picture) }}"
                >
            </div>

            <button type="submit" class="btn btn-primary">Guardar Alterações</button>
            <a href="{{ route('profile.show') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </section>
@endsection