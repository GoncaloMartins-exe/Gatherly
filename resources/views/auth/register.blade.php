@extends('layouts.app')

@section('title', 'Registo - Gatherly')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h2 class="card-title text-center mb-4">Criar Conta</h2>

                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                        @csrf

                        {{-- Grupo: Nome --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nome</label>
                            <input id="name" type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required
                                autofocus autocomplete="name">
                            @error('name')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Grupo: Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">E-Mail</label>
                            <input id="email" type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                                required autocomplete="email">
                            @error('email')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" required
                                autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Confirmar Password --}}
                        <div class="mb-3">
                            <label for="password-confirm" class="form-label">Confirmar Password</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                                required autocomplete="new-password">
                        </div>

                        {{-- Foto de Perfil --}}
                        <div class="mb-3">
                            <label for="profile_picture" class="form-label">Foto de Perfil (Opcional)</label>
                            <input id="profile_picture" type="file" name="profile_picture"
                                class="form-control @error('profile_picture') is-invalid @enderror" accept="image/*">
                            @error('profile_picture')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Botões --}}
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Registar</button>
                            <a class="btn btn-outline-secondary" href="{{ route('login') }}">
                                Já tens conta? Faz Login
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection