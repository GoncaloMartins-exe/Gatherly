@extends('layouts.app')

@section('title', 'Redefinir Password - Gatherly')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h2 class="card-title text-center mb-4">Redefinir Password</h2>

                {{-- Status / errors --}}
                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    {{-- Token --}}
                    <input type="hidden" name="token" value="{{ $token }}">

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ $email ?? old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            required
                            autofocus
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label for="password" class="form-label">Nova Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirmar Password</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Redefinir Password
                        </button>
                    </div>

                </form>

                <div class="mt-3 text-center">
                    <a href="{{ route('login') }}">Voltar ao login</a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
