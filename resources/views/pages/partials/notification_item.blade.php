@php
    $type = $notification->details ? $notification->details->type : 'default';
    
    $icon = match($type) {
        'comment' => 'bi-chat-left-text',
        'poll' => 'bi-bar-chart',
        'invitation' => 'bi-envelope-paper',
        'eventupdate' => 'bi-info-circle',
        default => 'bi-bell'
    };
    $color = match($type) {
        'comment' => 'text-primary',
        'poll' => 'text-success',
        'invitation' => 'text-warning',
        'eventupdate' => 'text-info',
        default => 'text-secondary'
    };
    
    $link = ($notification->details && $notification->details->event_id) 
            ? route('events.show', $notification->details->event_id) 
            : '#';

    $message = $notification->details ? $notification->details->message : 'Sem detalhes.';
    $eventTitle = ($notification->details && $notification->details->event) ? $notification->details->event->title : null;
@endphp

<div class="list-group-item list-group-item-action d-flex align-items-start gap-3 py-3 {{ !$notification->is_read ? 'bg-light border-start border-4 border-primary' : '' }}">
    
    <div class="fs-4 {{ $color }}">
        <i class="bi {{ $icon }}"></i>
    </div>

    <div class="flex-grow-1">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <h6 class="mb-0 fw-bold">
                @if($type == 'comment') Novo Comentário
                @elseif($type == 'poll') Nova Sondagem
                @elseif($type == 'invitation') Convite Recebido
                @elseif($type == 'eventupdate') Atualização de Evento
                @else Notificação
                @endif
            </h6>
            <small class="text-muted">{{ $notification->created_at ? $notification->created_at->diffForHumans() : '' }}</small>
        </div>
        
        <p class="mb-1 text-secondary">{{ $message }}</p>
        
        @if($eventTitle)
            <small class="text-muted">
                Evento: <strong>{{ $eventTitle }}</strong>
            </small>
        @endif
        
        <div class="mt-2">
            <a href="{{ $link }}" class="btn btn-sm btn-outline-primary stretched-link">Ver Detalhes</a>
            
            @if(!$notification->is_read)
                <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="d-inline position-relative" style="z-index: 2;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-link text-decoration-none text-muted p-0 ms-2">Marcar como lida</button>
                </form>
            @endif
        </div>
    </div>
</div>