@extends('layouts.app')

@section('title', 'Criar Novo Evento - Gatherly')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">Criar Novo Evento</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">Ups! Verifica os erros abaixo.</div>
                @endif

                <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- INCLUIR O FORMULÁRIO  --}}
                    @include('pages.partials.event-form')

                    {{-- Botões específicos --}}
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">Criar Evento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/image_preview.js') }}" defer></script>
    <script src="{{ asset('js/event_map_form.js') }}" defer></script>
    
    @once
        <script 
            src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_api_key') }}&loading=async&libraries=places,marker&callback=initAllMaps" 
            async defer>
        </script>
        <script>
            window.initAllMaps = function() {
                if (typeof window.initFormMap === "function") window.initFormMap();
                if (typeof window.initEventMap === "function") window.initEventMap();
            };
        </script>
    @endonce
@endpush