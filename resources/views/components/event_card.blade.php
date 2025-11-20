@props(['event'])

{{-- Adicionamos 'position-relative' aqui para a foto se posicionar em relação ao card --}}
<div class="card h-100 position-relative">
    
    {{-- FOTO DO CRIADOR (Canto Superior Direito) --}}
    <div class="position-absolute top-0 end-0 m-3" title="Organizado por {{ $event->creator->name ?? 'Desconhecido' }}">
        <img 
            src="{{ $event->creator ? $event->creator->getProfileImage() : 'https://placehold.co/30x30?text=?' }}" 
            alt="{{ $event->creator->name ?? 'Criador' }}"
            class="rounded-circle border border-white shadow-sm"
            width="32" 
            height="32"
            style="object-fit: cover;"
        >
    </div>

    <div class="card-body d-flex flex-column pt-4"> {{-- Adicionei pt-4 para dar espaço se o título for longo --}}
        
        {{-- Título --}}
        <h5 class="card-title pe-4"> {{-- pe-4 (padding-end) para o texto não ficar por baixo da foto --}}
            <a href="{{ route('events.show', $event->id) }}" class="text-decoration-none text-dark fw-bold">
                {{ $event->title }}
            </a>
        </h5>

        {{-- Subtítulo --}}
        <h6 class="card-subtitle mb-3 text-muted small">
            {{ $event->start_date->format('d/m/Y, H:i') }}
        </h6>
        
        <p class="card-text text-secondary small mb-3">
            <i class="bi bi-geo-alt-fill me-1"></i> {{ $event->location }}
        </p>

        {{-- Botão Ver Detalhes --}}
        <a href="{{ route('events.show', $event->id) }}" class="btn btn-sm btn-outline-primary mt-auto">
            Ver Detalhes
        </a>
    </div>
</div>