@extends('layouts.app')

@section('title', 'Todos os Eventos - Gatherly')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Próximos Eventos</h2>
    </div>

    <div class="row g-4">
        @forelse ($events as $event)
            <div class="col-12 col-md-6 col-lg-4">
                <x-event_card :event="$event" />
            </div> 
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Não existem eventos públicos agendados de momento.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $events->links() }} 
    </div>
</div>
@endsection