@props(['event'])


<div class="card h-100">
    
    {{-- (adicionar <img ... class="card-img-top"> aqui) --}}

    <div class="card-body d-flex flex-column"> 
        
        {{-- Título --}}
        <h5 class="card-title">
            {{-- Link para página de detalhes --}}
            <a href="{{ route('events.show', $event->id) }}" class="text-decoration-none">
                {{ $event->title }}
            </a>
        </h5>

        {{-- Subtítulo --}}
        <h6 class="card-subtitle mb-2 text-muted">
            {{ $event->start_date->format('d/m/Y H:i') }}
        </h6>
        <p class="card-text text-muted" style="margin-bottom: 1rem;">
            {{ $event->location }}
        </p>

        {{-- Ver detalhes --}}
        <a href="{{ route('events.show', $event->id) }}" class="btn btn-outline-primary mt-auto">
            Ver Detalhes
        </a>
    </div>
</div>