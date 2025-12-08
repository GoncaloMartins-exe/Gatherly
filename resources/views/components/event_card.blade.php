@props(['event'])

@php
    $user = auth()->user();
    $isCancelled = $event->status === 'cancelled';
    
    $isOwner = $user && $event->creator_id === $user->id;
    
    $membership = $user ? $event->attendees()->where('user_id', $user->id)->first() : null;
    
    $isConfirmed = $membership && $membership->pivot->status === 'confirmed';
    $isPending = $membership && $membership->pivot->status === 'pending';
    $isAwaitingPayment = $membership && $membership->pivot->status === 'awaiting_payment';
@endphp

<div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative group-card {{ $isCancelled ? 'opacity-50 bg-light' : 'hover-scale' }}">
    
    {{-- ÁREA DA IMAGEM --}}
    <div class="position-relative" style="height: 160px; background-color: #e9ecef;">
        
        <img src="{{ $event->image_path ? asset('storage/' . $event->image_path) : 'https://placehold.co/600x400/4f46e5/ffffff?text=Gatherly+Event' }}" 
             alt="{{ $event->title }}" 
             class="w-100 h-100 object-fit-cover">

        {{-- A. CANCELADO --}}
        @if($isCancelled)
            <div class="position-absolute top-50 start-50 translate-middle badge bg-danger bg-opacity-100 shadow px-3 py-2 fs-6 rounded-pill text-uppercase z-3">
                CANCELADO
            </div>
        @else
            {{-- DATA --}}
            <div class="position-absolute top-0 start-0 m-3 bg-white rounded-3 text-center shadow-sm p-2 z-2" style="min-width: 50px; line-height: 1;">
                <div class="fw-bold text-danger" style="font-size: 1.1rem;">
                    {{ $event->start_date->format('d') }}
                </div>
                <div class="text-uppercase text-muted" style="font-size: 0.65rem; font-weight: 700;">
                    {{ $event->start_date->format('M') }}
                </div>
            </div>

            {{-- BADGES DE STATUS--}}
            <div class="position-absolute top-0 end-0 m-3 d-flex flex-column align-items-end gap-2 z-2">
                
                {{-- Status do Utilizador --}}
                @if($isOwner)
                    <span class="badge bg-primary bg-gradient rounded-pill shadow d-flex align-items-center gap-2 px-3 py-2">
                        <i class="bi bi-star-fill text-warning"></i>
                        <span class="fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Organizador</span>
                    </span>

                @elseif($isConfirmed)
                    <span class="badge bg-success bg-gradient rounded-pill shadow d-flex align-items-center gap-2 px-3 py-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span class="fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Confirmado</span>
                    </span>

                {{-- AGUARDA PAGAMENTO --}}
                @elseif($isAwaitingPayment)
                    <span class="badge bg-info bg-gradient text-dark rounded-pill shadow d-flex align-items-center gap-2 px-3 py-2">
                        <i class="bi bi-credit-card-2-front-fill"></i>
                        <span class="fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Pagar</span>
                    </span>

                @elseif($isPending)
                    <span class="badge bg-warning bg-gradient text-dark rounded-pill shadow d-flex align-items-center gap-2 px-3 py-2">
                        <i class="bi bi-hourglass-split"></i>
                        <span class="fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">Pendente</span>
                    </span>
                @endif

                {{-- 2. Badge de Privacidade --}}
                @if($event->visibility === 'private')
                    <span class="badge bg-dark bg-opacity-75 rounded-pill backdrop-blur shadow-sm">
                        <i class="bi bi-lock-fill me-1"></i> Privado
                    </span>
                @endif
            </div>
        @endif
    </div>

    {{-- 2. CORPO DO CARD --}}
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
            @if($isCancelled)
                <button class="btn btn-secondary btn-sm rounded-pill w-100 fw-semibold disabled" style="opacity: 0.7;">
                    Evento Cancelado
                </button>
            @elseif($isAwaitingPayment)
                <a href="{{ route('events.show', $event->id) }}" class="btn btn-info btn-sm rounded-pill w-100 fw-bold text-white stretched-link">
                    Pagar Bilhete
                </a>
            @else
                <a href="{{ route('events.show', $event->id) }}" class="btn btn-primary btn-sm rounded-pill w-100 fw-semibold stretched-link">
                    Ver Detalhes
                </a>
            @endif
        </div>
    </div>
</div>