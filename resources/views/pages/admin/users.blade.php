@extends('layouts.app')

@section('title', 'Administração de Utilizadores')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestão de Utilizadores</h2>

            <div class="d-flex gap-2"></div>
                <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                    <i class="bi bi-person-plus"></i> Criar Utilizador
                </a>
                {{-- Barra de Pesquisa --}}
                <form action="{{ route('admin.users') }}" method="GET" class="d-flex">
                    <input class="form-control me-2" type="search" name="query" placeholder="Pesquisar utilizador..."
                        value="{{ $query }}">
                    <button class="btn btn-outline-primary" type="submit">Pesquisar</button>
                </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Utilizador</th>
                        <th>Email</th>
                        <th>Data Registo</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $user->getProfileImage() }}" class="rounded-circle me-2" width="32"
                                        height="32">
                                    <span>{{ $user->name }}</span>
                                    @if($user->roles->contains('name', 'admin'))
                                        <span class="badge bg-warning text-dark ms-2">Admin</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td class="text-end">

                                @if(Auth::id() !== $user->id)

                                    {{-- BOTÃO BLOQUEAR/DESBLOQUEAR --}}
                                    <form action="{{ route('admin.users.block', $user->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        @if($user->is_blocked)
                                            <button type="submit" class="btn btn-sm btn-success me-1">
                                                Desbloquear
                                            </button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-warning me-1">
                                                Bloquear
                                            </button>
                                        @endif
                                    </form>
                                @endif

                                @if(Auth::id() !== $user->id)

                                    {{-- Botão Apagar --}}
                                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Tem a certeza?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Eliminar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
    </div>
@endsection