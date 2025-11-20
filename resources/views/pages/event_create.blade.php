@extends('layouts.app')

@section('title', 'Criar Novo Evento - Gatherly')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h2 class="card-title text-center mb-4">Criar Novo Evento</h2>

                {{-- Bloco de Erros --}}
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

                <form method="POST" action="{{ route('events.store') }}">
                    @csrf 

                    {{-- Título --}}
                    <div class="mb-3">
                        <label for="title" class="form-label">Título do Evento</label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}"
                            required
                        >
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                   {{-- Categorias (Estilo "Tags" Interativas) --}}
                    <div class="mb-4">
                        <label class="form-label d-block">Categorias <span class="text-muted small">(Seleciona pelo menos uma)</span></label>
                        
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($categories as $category)
                                <input 
                                    type="checkbox" 
                                    class="btn-check" 
                                    name="categories[]" 
                                    id="category-{{ $category->id }}" 
                                    value="{{ $category->id }}" 
                                    autocomplete="off"
                                    @checked(in_array($category->id, old('categories', [])))
                                >
                                
                                <label class="btn btn-outline-primary rounded-pill px-3" for="category-{{ $category->id }}">
                                    {{ $category->name }}
                                </label>
                            @endforeach
                        </div>

                        @error('categories')
                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Descrição --}}
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição</label>
                        <textarea
                            id="description"
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="5"
                            required
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Row para as datas  --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Data e Hora de Início</label>
                            <input
                                id="start_date"
                                name="start_date"
                                type="datetime-local"
                                class="form-control @error('start_date') is-invalid @enderror"
                                value="{{ old('start_date') }}"
                                required
                            >
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Data e Hora de Fim</label>
                            <input
                                id="end_date"
                                name="end_date"
                                type="datetime-local"
                                class="form-control @error('end_date') is-invalid @enderror"
                                value="{{ old('end_date') }}"
                                required
                            >
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Localização --}}
                    <div class="mb-3">
                        <label for="location" class="form-label">Localização</label>
                        <input
                            id="location"
                            name="location"
                            type="text"
                            class="form-control @error('location') is-invalid @enderror"
                            value="{{ old('location') }}"
                            required
                        >
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Visibilidade --}}
                    <div class="mb-3">
                        <label for="visibility" class="form-label">Visibilidade</label>
                        <select 
                            id="visibility" 
                            name="visibility" 
                            class="form-select @error('visibility') is-invalid @enderror" 
                            required
                        >
                            <option value="public" @selected(old('visibility') == 'public')>
                                Público (Qualquer pessoa pode ver)
                            </option>
                            <option value="private" @selected(old('visibility') == 'private')>
                                Privado (Apenas convidados podem ver)
                            </option>
                        </select>
                        @error('visibility')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Row para Capacidade e Preço  --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="capacity" class="form-label">Capacidade (Nº de pessoas)</label>
                            <input
                                id="capacity"
                                name="capacity"
                                type="number"
                                class="form-control @error('capacity') is-invalid @enderror"
                                min="1"
                                value="{{ old('capacity', 1) }}"
                                required
                            >
                            @error('capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Preço (€)</label>
                            <input
                                id="price"
                                name="price"
                                type="number"
                                class="form-control @error('price') is-invalid @enderror"
                                min="0"
                                step="0.01" 
                                value="{{ old('price', 0) }}"
                                required
                            >
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Botão de Submissão --}}
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Criar Evento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection