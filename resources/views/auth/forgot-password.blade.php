@extends('layouts.app')

@section('title', 'Recuperar Password - Gatherly')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h2 class="card-title text-center mb-4">Recuperar Password</h2>

                {{-- Status / success message --}}
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            Enviar link de recuperação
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
