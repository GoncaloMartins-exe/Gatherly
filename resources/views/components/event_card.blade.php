@props(['event'])

@php
    $isCancelled = $event->status === 'cancelled';
@endphp

<div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative group-card {{ $isCancelled ? 'opacity-50 bg-light' : 'hover-scale' }}">
    
    {{-- 1. IMAGEM DE CAPA --}}
    <div class="position-relative" style="height: 160px; background-color: #e9ecef;">
        
        <img src="{{ $event->image_path ? asset('storage/' . $event->image_path) : 'https://placehold.co/600x400/4f46e5/ffffff?text=Gatherly+Event' }}" 
             alt="{{ $event->title }}" 
             class="w-100 h-100 object-fit-cover">

        {{-- Badge de CANCELADO --}}
        @if($isCancelled)
            <div class="position-absolute top-50 start-50 translate-middle badge bg-danger bg-opacity-75 shadow-sm px-3 py-2 fs-6">                CANCELADO
            </div>
        @else
            {{-- Badge de Data --}}
            <div class="position-absolute top-0 start-0 m-3 bg-white rounded-3 text-center shadow-sm p-2" style="min-width: 50px; line-height: 1;">
                <div class="fw-bold text-danger" style="font-size: 1.1rem;">
                    {{ $event->start_date->format('d') }}
                </div>
                <div class="text-uppercase text-muted" style="font-size: 0.65rem; font-weight: 700;">
                    {{ $event->start_date->format('M') }}
                </div>
            </div>
        @endif

        {{-- Badge de Visibilidade --}}
        @if($event->is_private)
            <div class="position-absolute top-0 end-0 m-3 badge bg-dark bg-opacity-75 rounded-pill backdrop-blur">                <i class="bi bi-lock-fill me-1"></i> Privado
            </div>
        @endif
    </div>

    {{-- 2. CARD --}}
    <div class="card-body d-flex flex-column pt-4 position-relative">
        
        {{-- FOTO DO CRIADOR --}}
        <div class="position-absolute" style="top: -25px; right: 20px;">
            <img src="{{ $event->creator ? $event->creator->getProfileImage() : 'https://placehold.co/50x50?text=?' }}" 
                 alt="{{ $event->creator->name ?? 'Criador' }}"
                 class="rounded-circle border border-3 border-white shadow-sm"
                 width="50" height="50"
                 data-bs-toggle="tooltip" 
                 title="Organizado por {{ $event->creator->name ?? 'Desconhecido' }}"
                 style="object-fit: cover;">
        </div>

        {{-- Título --}}
        <h6 class="card-title fw-bold text-dark mb-2 text-truncate pe-4" title="{{ $event->title }}">
            {{ $event->title }}
        </h6>

        {{-- Localização e Hora --}}
        <div class="mb-3 small text-muted">
            <div class="d-flex align-items-center mb-1">
                <i class="bi bi-clock me-2 text-primary"></i>
                <span>{{ $event->start_date->format('H:i') }}</span>
            </div>
            <div class="d-flex align-items-center text-truncate">
                <i class="bi bi-geo-alt-fill me-2 text-danger"></i>
                <span class="text-truncate">{{ $event->location }}</span>
            </div>
        </div>

        {{-- Footer do Card --}}
        <div class="mt-auto pt-3 border-top border-light">
            <a href="{{ route('events.show', $event->id) }}" class="btn btn-primary btn-sm rounded-pill w-100 fw-semibold stretched-link">
                Ver Detalhes
            </a>
        </div>
    </div>
</div>