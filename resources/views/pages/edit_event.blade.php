@extends('layouts.app')

@section('title', 'Editar Evento - Gatherly')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">Editar Evento</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">Ups! Verifica os erros abaixo.</div>
                @endif

                <form method="POST" action="{{ route('events.update', $event->id) }}">
                    @csrf
                    @method('PUT') 

                    @include('pages.partials.event-form')

                    {{-- Botões específicos --}}
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg">Guardar Alterações</button>
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection