@extends('layouts.app')

@section('title', 'Login - Gatherly')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h2 class="card-title text-center mb-4">Login</h2>

                {{-- Mensagens de Sucesso --}}
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Grupo: Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                        >
                        @error('email')
                            <div class="invalid-feedback" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Grupo: Password --}}
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            required
                            autocomplete="current-password"
                        >
                        @error('password')
                            <div class="invalid-feedback" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Grupo: Remember Me  --}}
                    <div class="form-check mb-3">
                        <input 
                            class="form-check-input" 
                            type="checkbox" 
                            name="remember" 
                            id="remember" 
                            @checked(old('remember'))
                        >
                        <label class="form-check-label" for="remember">
                            Lembrar-me
                        </label>
                    </div>

                    {{-- Botões --}}
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Login</button>
                        <a class="btn btn-outline-secondary" href="{{ route('register') }}">
                            Ainda não tens conta? Regista-te
                        </a>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
</div>
@endsection