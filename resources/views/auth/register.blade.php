@extends('layouts.app')

@section('title', 'Registo - Gatherly')

@section('content')
    <div class="row justify-content-center align-items-center py-5">
        <div class="col-md-8 col-lg-5">

            <div class="text-center mb-4">
                <h3 class="fw-bold">Junta-te ao Gatherly</h3>
                <p class="text-muted">Cria, partilha e vive momentos únicos.</p>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                        @csrf

                        {{-- ÁREA DE FOTO DE PERFIL --}}
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                {{-- Imagem de Preview --}}
                                <label for="profile_picture" class="cursor-pointer position-relative group-hover-overlay"
                                    style="cursor: pointer;">
                                    <img id="avatar-preview" src="https://placehold.co/120x120/e9ecef/495057?text=Foto"
                                        alt="Avatar"
                                        class="rounded-circle object-fit-cover shadow-sm border border-3 border-white bg-light"
                                        width="100" height="100">

                                    {{-- Ícone de Câmara --}}
                                    <div class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-1 border border-2 border-white shadow-sm d-flex align-items-center justify-content-center"
                                        style="width: 32px; height: 32px;">
                                        <i class="bi bi-camera-fill small"></i>
                                    </div>
                                </label>

                                {{-- Input Escondido --}}
                                <input id="profile_picture" type="file" name="profile_picture" class="d-none"
                                    accept="image/*">
                            </div>
                            <div class="small text-muted mt-2">Escolhe uma foto de perfil</div>
                            @error('profile_picture')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        {{-- Nome --}}
                        <div class="form-floating mb-3">
                            <input type="text"
                                class="form-control rounded-3 bg-light border-0 @error('name') is-invalid @enderror"
                                id="name" name="name" placeholder="Teu Nome" value="{{ old('name') }}" required autofocus>
                            <label for="name" class="text-muted">Nome Completo</label>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Email --}}
                        <div class="form-floating mb-3">
                            <input type="email"
                                class="form-control rounded-3 bg-light border-0 @error('email') is-invalid @enderror"
                                id="email" name="email" placeholder="nome@exemplo.com" value="{{ old('email') }}" required>
                            <label for="email" class="text-muted">Endereço de Email</label>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Passwords --}}
                        <div class="row g-2 mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password"
                                        class="form-control rounded-3 bg-light border-0 @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="Password" required>
                                    <label for="password" class="text-muted">Password</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" class="form-control rounded-3 bg-light border-0"
                                        id="password-confirm" name="password_confirmation" placeholder="Confirmar" required>
                                    <label for="password-confirm" class="text-muted">Confirmar</label>
                                </div>
                            </div>
                            @error('password')<div class="col-12 text-danger small mt-1 ps-2">{{ $message }}</div>@enderror
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm">
                                Criar Conta
                            </button>
                            <div class="text-center">
                                <span class="text-muted small">Já tens conta?</span>
                                <a href="{{ route('login') }}" class="text-decoration-none fw-bold ms-1">Faz Login</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/image_preview.js') }}"></script>
    @endpush
@endsection