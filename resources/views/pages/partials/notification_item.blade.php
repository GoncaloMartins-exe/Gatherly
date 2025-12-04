@php
    $details = $notification->details;
    $type = $details && isset($details->type) ? $details->type : 'default';
    
    $eventId = $details->event_id ?? null;

    if (!$eventId && $type === 'invitation' && $details->invitation) {
        $eventId = $details->invitation->event_id;
    }

    // --- 1. CONFIGURAÇÃO VISUAL  ---
    $config = match($type) {
        // Comentários
        'comment' => [
            'icon' => 'bi-chat-text-fill', 
            'color' => 'text-primary', 
            'bg' => 'bg-primary-subtle'
        ],
        
        // Votações
        'poll' => [
            'icon' => 'bi-bar-chart-fill', 
            'color' => 'text-success', 
            'bg' => 'bg-success-subtle'
        ],
        
        // Convites
        'invitation' => [
            'icon' => 'bi-envelope-paper-fill', 
            'color' => 'text-warning', 
            'bg' => 'bg-warning-subtle'
        ],
        
        // Pedido para Entrar 
        'event_update_request' => [
            'icon' => 'bi-person-plus-fill', 
            'color' => 'text-danger', 
            'bg' => 'bg-danger-subtle'
        ],

        // Pedido Aceite 
        'event_update_accepted' => [
            'icon' => 'bi-check-circle-fill', 
            'color' => 'text-success', 
            'bg' => 'bg-success-subtle'
        ],

        // Pedido Rejeitado 
        'event_update_rejected' => [
            'icon' => 'bi-x-circle-fill', 
            'color' => 'text-secondary', 
            'bg' => 'bg-secondary-subtle'
        ],

        // Update Genérico
        'eventupdate' => [
            'icon' => 'bi-info-circle-fill', 
            'color' => 'text-info', 
            'bg' => 'bg-info-subtle'
        ],

        default => [
            'icon' => 'bi-bell-fill', 
            'color' => 'text-secondary', 
            'bg' => 'bg-light'
        ]
    };

    // --- 2. LÓGICA DE REDIRECIONAMENTO ---
    $link = '#';

    switch ($type) {
        
        // CASO 1
        case 'event_update_request':
            if ($eventId) {
                $link = route('events.my', [
                    'tab' => 'created',       
                    'target' => $eventId      
                ]);
            }
            break;

        // CASO 2
        case 'event_update_accepted':
             if ($eventId) {
                $link = route('events.show', $eventId);
             }
             break;

        // CASO 3
        case 'event_update_rejected':
             $link = route('events.index'); 
             break;

        // CASO 4
        case 'invitation':
            $link = route('events.my', ['tab' => 'invited']); 
            break;

        // CASO 5
        default:
            if ($eventId) {
                $link = route('events.show', $eventId);
            } elseif ($details->comment && $details->comment->event_id) {
                 $link = route('events.show', $details->comment->event_id);
            } elseif ($details->poll && $details->poll->event_id) {
                 $link = route('events.show', $details->poll->event_id);
            }
            break;
    }

    $message = $details ? $details->message : 'Nova notificação.';
    
    $title = match($type) {
        'comment' => 'Novo Comentário',
        'poll' => 'Nova Sondagem',
        'invitation' => 'Convite Recebido',
        'event_update_request' => 'Pedido de Entrada',
        'event_update_accepted' => 'Candidatura Aceite!',
        'event_update_rejected' => 'Candidatura Recusada',
        default => 'Atualização'
    };

    $itemClasses = !$notification->is_read ? 'bg-primary-subtle bg-opacity-10' : 'bg-white';
@endphp

<div class="list-group-item list-group-item-action p-3 border-0 border-bottom {{ $itemClasses }} position-relative notification-hover">
    <div class="d-flex align-items-center gap-3">
        
        {{-- Ícone --}}
        <div class="flex-shrink-0">
            <div class="rounded-circle d-flex align-items-center justify-content-center {{ $config['bg'] }}" style="width: 48px; height: 48px;">
                <i class="bi {{ $config['icon'] }} {{ $config['color'] }} fs-5"></i>
            </div>
        </div>

        {{-- Texto --}}
        <div class="flex-grow-1 min-w-0">
            <div class="d-flex justify-content-between align-items-baseline">
                <h6 class="mb-1 fw-bold text-dark text-truncate" style="font-size: 0.95rem;">
                    {{ $title }}
                </h6>
                <small class="text-muted ms-2" style="font-size: 0.75rem;">
                    {{ $notification->created_at->diffForHumans() }}
                </small>
            </div>
            
            <p class="mb-0 text-secondary small text-truncate" style="max-width: 90%;">
                {{ $message }}
            </p>
        </div>

        {{-- Marcar como Lida --}}
        <div class="flex-shrink-0 ms-2 d-flex flex-column align-items-end gap-1">
            @if(!$notification->is_read)
                <span class="badge bg-primary rounded-circle p-1 mb-2" style="width: 10px; height: 10px;">
                    <span class="visually-hidden">Nova</span>
                </span>
                <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="position-relative" style="z-index: 2;">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-link text-muted p-0" title="Marcar como lida" style="text-decoration: none;">
                        <i class="bi bi-check2-circle fs-5 hover-primary"></i>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <a href="{{ $link }}" class="stretched-link"></a>
</div>