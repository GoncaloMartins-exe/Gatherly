@extends('layouts.app')

@section('title', 'Login - Gatherly')

@section('content')
    <div class="row justify-content-center align-items-center min-vh-75">
        <div class="col-md-6 col-lg-4">

            <div class="text-center mb-4">
                <img src="{{ asset('images/Logotipo_Gatherly1.png') }}" alt="Logo" width="60" class="mb-3">
                <h3 class="fw-bold">Bem-vindo de volta!</h3>
                <p class="text-muted">Inicia sessão para continuar.</p>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    @if (session('success'))
                        <div
                            class="alert alert-success rounded-3 border-0 bg-success bg-opacity-10 text-success d-flex align-items-center mb-4">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div>
                    @endif
                    @if (session('status'))
                        <div
                            class="alert alert-info rounded-3 border-0 bg-info bg-opacity-10 text-info d-flex align-items-center mb-4">
                            <i class="bi bi-info-circle-fill me-2"></i> {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        {{-- Email --}}
                        <div class="form-floating mb-3">
                            <input type="email"
                                class="form-control rounded-3 bg-light border-0 @error('email') is-invalid @enderror"
                                id="email" name="email" placeholder="nome@exemplo.com" value="{{ old('email') }}" required
                                autofocus>
                            <label for="email" class="text-muted">Endereço de Email</label>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Password --}}
                        <div class="form-floating mb-3">
                            <input type="password"
                                class="form-control rounded-3 bg-light border-0 @error('password') is-invalid @enderror"
                                id="password" name="password" placeholder="Password" required>
                            <label for="password" class="text-muted">Password</label>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none small text-primary fw-bold"
                                    href="{{ route('password.request') }}">
                                    Esqueceste a password?
                                </a>
                            @endif
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm">
                                Entrar
                            </button>
                            <a href="{{ route('register') }}"
                                class="btn btn-light btn-lg rounded-pill fw-bold text-secondary">
                                Criar Conta
                            </a>
                            <a href="{{ route('google.login') }}"
                                class="btn btn-outline-dark btn-lg rounded-pill fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2">
                                <img src="https://www.gstatic.com/images/branding/product/1x/gsa_512dp.png" width="20"
                                    alt="Google Logo">
                                Continuar com o Google
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection