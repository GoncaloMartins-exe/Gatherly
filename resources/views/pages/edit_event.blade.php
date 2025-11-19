@extends('layouts.app')

@section('title', 'Editar Evento - Gatherly')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h2 class="card-title text-center mb-4">Editar Evento</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Ups!</strong> Verifica os erros abaixo.<br><br>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('events.update', $event->id) }}">
                    @csrf 
                    @method('PUT') 

                    {{-- Título --}}
                    <div class="mb-3">
                        <label for="title" class="form-label">Título do Evento</label>
                        <input id="title" name="title" type="text" 
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $event->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Descrição --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição</label>
                        <textarea id="description" name="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror"
                                  required>{{ old('description', $event->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Datas --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Início</label>
                            <input id="start_date" name="start_date" type="datetime-local"
                                   class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date', $event->start_date->format('Y-m-d\TH:i')) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Fim</label>
                            <input id="end_date" name="end_date" type="datetime-local"
                                   class="form-control @error('end_date') is-invalid @enderror"
                                   value="{{ old('end_date', $event->end_date->format('Y-m-d\TH:i')) }}" required>
                        </div>
                    </div>

                    {{-- Localização --}}
                    <div class="mb-3">
                        <label for="location" class="form-label">Localização</label>
                        <input id="location" name="location" type="text"
                               class="form-control @error('location') is-invalid @enderror"
                               value="{{ old('location', $event->location) }}" required>
                    </div>

                    {{-- Visibilidade --}}
                    <div class="mb-3">
                        <label for="visibility" class="form-label">Visibilidade</label>
                        <select id="visibility" name="visibility" class="form-select" required>
                            <option value="public" @selected(old('visibility', $event->visibility) == 'public')>Público</option>
                            <option value="private" @selected(old('visibility', $event->visibility) == 'private')>Privado</option>
                        </select>
                    </div>

                    {{-- Capacidade e Preço --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="capacity" class="form-label">Capacidade</label>
                            <input id="capacity" name="capacity" type="number" min="1"
                                   class="form-control @error('capacity') is-invalid @enderror"
                                   value="{{ old('capacity', $event->capacity) }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Preço (€)</label>
                            <input id="price" name="price" type="number" min="0" step="0.01"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $event->price) }}" required>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Guardar Alterações</button>
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

