@extends('layouts.app')

@section('title', 'Criar Novo Evento - Gatherly')

@section('content')
    <section class="container">
        <h2>Criar Novo Evento</h2>

        {{-- Mostrar Erros de Validação (se existirem) --}}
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

        {{-- O formulário aponta para a rota 'events.store' (POST) --}}
        <form method="POST" action="{{ route('events.store') }}">
            @csrf  {{-- Token de segurança obrigatório do Laravel --}}

            {{-- Título --}}
            <label for="title">Título do Evento</label>
            <input
                id="title"
                name="title"
                type="text"
                value="{{ old('title') }}" {{-- old() preenche com o valor antigo se a validação falhar --}}
                required
            >

            {{-- Descrição --}}
            <label for="description">Descrição</label>
            <textarea
                id="description"
                name="description"
                rows="5"
                required
            >{{ old('description') }}</textarea>

            {{-- Data de Início --}}
            <label for="start_date">Data e Hora de Início</label>
            <input
                id="start_date"
                name="start_date"
                type="datetime-local" {{-- Input de calendário e hora --}}
                value="{{ old('start_date') }}"
                required
            >

            {{-- Data de Fim --}}
            <label for="end_date">Data e Hora de Fim</label>
            <input
                id="end_date"
                name="end_date"
                type="datetime-local"
                value="{{ old('end_date') }}"
                required
            >

            {{-- Localização --}}
            <label for="location">Localização</label>
            <input
                id="location"
                name="location"
                type="text"
                value="{{ old('location') }}"
                required
            >

            {{-- Visibilidade --}}
            <label for="visibility">Visibilidade</label>
            <select id="visibility" name="visibility" required>
                <option value="public" @selected(old('visibility') == 'public')>
                    Público (Qualquer pessoa pode ver)
                </option>
                <option value="private" @selected(old('visibility') == 'private')>
                    Privado (Apenas convidados podem ver)
                </option>
            </select>

            {{-- Capacidade --}}
            <label for="capacity">Capacidade (Nº de pessoas)</label>
            <input
                id="capacity"
                name="capacity"
                type="number"
                min="1"
                value="{{ old('capacity', 1) }}"
                required
            >

            {{-- Preço --}}
            <label for="price">Preço (€)</label>
            <input
                id="price"
                name="price"
                type="number"
                min="0"
                step="0.01" {{-- Permite cêntimos --}}
                value="{{ old('price', 0) }}"
                required
            >

            <button type="submit">Criar Evento</button>
        </form>
    </section>
@endsection