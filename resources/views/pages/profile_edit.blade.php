@extends('layouts.app')

@section('title', 'Editar Perfil - Gatherly')

@section('content')

    {{-- Lógica para determinar se é Edição de Perfil Próprio ou Edição via Admin --}}
    @php
        $isAdminEditing = request()->routeIs('admin.users.edit');
        
        $formAction = $isAdminEditing ? route('admin.users.update', $user->id) : route('profile.update');
        
        $cancelLink = $isAdminEditing ? route('admin.users') : route('profile.show');

        $pageTitle = $isAdminEditing ? "Editar Utilizador: {$user->name}" : "Editar o meu Perfil";
    @endphp

    <div class="row justify-content-center py-4">
        <div class="col-md-8 col-lg-6">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <h3 class="fw-bold mb-4 d-flex align-items-center">
                        <i class="bi {{ $isAdminEditing ? 'bi-shield-lock' : 'bi-person-gear' }} me-2 text-primary"></i> 
                        {{ $pageTitle }}
                    </h3>

                    {{-- Mostrar Erros de Validação --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3 border-0 bg-danger bg-opacity-10 text-danger mb-4">
                            <div class="d-flex align-items-center fw-bold mb-2">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> Ups! Algo correu mal.
                            </div>
                            <ul class="mb-0 small ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        {{-- SECÇÃO 1: FOTO DE PERFIL --}}
                        <div class="text-center mb-5">
                            <div class="position-relative d-inline-block">
                                <label for="profile_picture" class="cursor-pointer position-relative group-hover-overlay" style="cursor: pointer;" data-bs-toggle="tooltip" title="Alterar foto">
                                    {{-- Imagem Atual --}}
                                    <img id="avatar-preview"
                                         src="{{ $user->getProfileImage() }}"
                                         alt="Avatar de {{ $user->name }}"
                                         class="rounded-circle object-fit-cover shadow-sm border border-4 border-white bg-light hover-scale"
                                         width="120" height="120"
                                         style="transition: transform 0.2s;">

                                    {{-- Ícone de Edição --}}
                                    <div class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 border border-3 border-white shadow-sm d-flex align-items-center justify-content-center"
                                         style="width: 40px; height: 40px;">
                                        <i class="bi bi-pencil-fill small"></i>
                                    </div>
                                </label>
                                <input id="profile_picture" name="profile_picture" type="file" class="d-none" accept="image/*">
                            </div>
                            <div class="small text-muted mt-2">Clica na imagem para alterar.</div>
                            @error('profile_picture')
                                <div class="text-danger small fw-bold mt-2">{{ $message }}</div>
                            @enderror
                        </div>


                        {{-- SECÇÃO 2: DADOS PESSOAIS --}}

                        {{-- Nome --}}
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold small text-uppercase text-muted">Nome</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 ps-3"><i class="bi bi-person text-muted"></i></span>
                                <input id="name" name="name" type="text"
                                       class="form-control form-control-lg bg-light border-0 rounded-end-3 px-3 @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                            </div>
                            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold small text-uppercase text-muted">Email <i class="bi bi-lock-fill ms-1 opacity-50"></i></label>
                            <div class="input-group opacity-75">
                                <span class="input-group-text bg-secondary bg-opacity-10 border-0 ps-3 text-muted"><i class="bi bi-envelope"></i></span>
                                <input id="email" type="email"
                                       class="form-control form-control-lg bg-secondary bg-opacity-10 border-0 rounded-end-3 px-3 text-muted"
                                       value="{{ $user->email }}" disabled readonly>
                            </div>
                            <div class="form-text small mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                @if($isAdminEditing)
                                    O email não pode ser alterado nesta interface.
                                @else
                                    Por motivos de segurança, o email não pode ser alterado aqui.
                                @endif
                            </div>
                        </div>

                        {{-- Biografia --}}
                        <div class="mb-4">
                            <label for="bio" class="form-label fw-bold small text-uppercase text-muted">Biografia <span class="fw-normal text-lowercase">(Opcional)</span></label>
                            <textarea id="bio" name="bio" rows="5"
                                      class="form-control bg-light border-0 rounded-3 p-3 @error('bio') is-invalid @enderror"
                                      placeholder="Sobre o utilizador...">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        {{-- Botões de Ação --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ $cancelLink }}" class="btn btn-light rounded-pill px-4 fw-bold text-secondary">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm hover-scale">
                                <i class="bi bi-check-lg me-2"></i>Guardar Alterações
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/image_preview.js') }}" defer></script>
@endpush