@php
    $details = $notification->details;
    $type = $details && isset($details->type) ? $details->type : 'default';

    $eventId = $details->event_id ?? null;

    if (!$eventId && $type === 'invitation' && $details->invitation) {
        $eventId = $details->invitation->event_id;
    }

    // --- 1. CONFIGURAÇÃO VISUAL ---
    $config = match ($type) {
        'comment' => [
            'icon' => 'bi-chat-text-fill',
            'color' => 'text-primary',
            'bg' => 'bg-primary-subtle'
        ],
        'poll' => [
            'icon' => 'bi-bar-chart-fill',
            'color' => 'text-success',
            'bg' => 'bg-success-subtle'
        ],
        'invitation' => [
            'icon' => 'bi-envelope-paper-fill',
            'color' => 'text-warning',
            'bg' => 'bg-warning-subtle'
        ],
        'file_uploaded' => [
            'icon' => 'bi-file-earmark-arrow-up-fill',
            'color' => 'text-primary',
            'bg' => 'bg-primary-subtle'
        ],
        'event_update_request', 'event_approval_request' => [
            'icon' => 'bi-person-exclamation',
            'color' => 'text-danger',
            'bg' => 'bg-danger-subtle'
        ],
        'event_update_accepted' => [
            'icon' => 'bi-check-circle-fill',
            'color' => 'text-success',
            'bg' => 'bg-success-subtle'
        ],
        'event_update_rejected' => [
            'icon' => 'bi-x-circle-fill',
            'color' => 'text-secondary',
            'bg' => 'bg-secondary-subtle'
        ],
        'eventupdate', 'event_edited' => [
            'icon' => 'bi-info-circle-fill',
            'color' => 'text-info',
            'bg' => 'bg-info-subtle'
        ],
        'participant_added' => [
            'icon' => 'bi-person-check-fill',
            'color' => 'text-success',
            'bg' => 'bg-success-subtle'
        ],
        'comment_vote' => [
            'icon' => 'bi-hand-thumbs-up-fill',
            'color' => 'text-info',
            'bg' => 'bg-info-subtle'
        ],
        'event_cancelled' => [
            'icon' => 'bi-x-octagon-fill',
            'color' => 'text-danger',
            'bg' => 'bg-danger-subtle'
        ],
        'ticket_gift' => [
            'icon' => 'bi-gift-fill',
            'color' => 'text-primary',
            'bg' => 'bg-primary-subtle'
        ],
        'event_message' => [
            'icon' => 'bi-megaphone-fill',
            'color' => 'text-warning',
            'bg' => 'bg-warning-subtle'
        ],
        'chat_message' => [
            'icon' => 'bi-chat-quote-fill',
            'color' => 'text-info',
            'bg' => 'bg-info-subtle'
        ],
        default => [
            'icon' => 'bi-bell-fill',
            'color' => 'text-secondary',
            'bg' => 'bg-light'
        ]
    };

    // --- 2. CONFIGURAÇÃO DA BADGE DE PRIORIDADE ---
    $priorityBadge = match ($notification->priority) {
        'high' => [
            'show' => true,
            'text' => 'Prioridade Alta',
            'class' => 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25'
        ],
        'medium' => [
            'show' => true,
            'text' => 'Importante',
            'class' => 'bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-25'
        ],
        default => ['show' => false]
    };

    // --- 3. LÓGICA DE REDIRECIONAMENTO ---
    $link = '#';

    switch ($type) {
        case 'file_uploaded':
            if ($eventId) {
                $link = route('events.files', $eventId);
            }
            break;

        case 'event_update_request':
        case 'event_approval_request':
            if ($eventId) {
                $link = route('events.my', [
                    'tab' => 'created',
                    'target' => $eventId
                ]);
            }
            break;

        case 'event_update_accepted':
        case 'participant_added':
            if ($eventId) {
                $link = route('events.show', $eventId);
            }
            break;

        case 'event_update_rejected':
            $link = route('events.index');
            break;

        case 'invitation':
            $link = route('events.my', ['tab' => 'invited']);
            break;

        case 'comment_vote':
            if ($details->comment) {
                $link = route('events.show', $details->comment->event_id) . '#comment-' . $details->comment_id;
            }
            break;

        case 'event_cancelled':
            $link = route('events.show', $eventId);
            break;

        case 'event_message':
            if ($eventId) {
                $link = route('events.show', $eventId);
            }
            break;
        case 'chat_message':
            if ($eventId) {
                $link = route('events.chat', $eventId);
            }
            break;

        default:
            if ($eventId) {
                $link = route('events.show', $eventId);
            } elseif ($details?->comment?->event_id) {
                $link = route('events.show', $details->comment->event_id);
            } elseif ($details?->poll?->event_id) {
                $link = route('events.show', $details->poll->event_id);
            }
            break;
    }

    $message = $details ? $details->message : 'Nova notificação.';

    $title = match ($type) {
        'comment' => 'Novo Comentário',
        'poll' => 'Nova Sondagem',
        'invitation' => 'Convite Recebido',
        'file_uploaded' => 'Novo Ficheiro',
        'event_update_request' => 'Pedido de Entrada',
        'event_approval_request' => 'Aprovação Necessária',
        'event_update_accepted' => 'Candidatura Aceite!',
        'event_update_rejected' => 'Candidatura Recusada',
        'event_edited' => 'Evento Atualizado',
        'participant_added' => 'Novo Participante',
        'ticket_gift' => 'Bilhete Oferecido!',
        'comment_vote' => 'Reação ao Comentário',
        'event_cancelled' => 'Evento Cancelado',
        'event_message' => 'Novo Aviso',
        'chat_message' => 'Nova Mensagem',
        default => 'Atualização'
    };
@endphp

{{-- ITEM DA NOTIFICAÇÃO --}}
<div id="notification-{{ $notification->id }}"
    class="list-group-item list-group-item-action p-3 border-0 border-bottom position-relative notification-item {{ !$notification->is_read ? 'bg-light' : '' }}"
    style="transition: background-color 0.2s;">

    <div class="d-flex align-items-start gap-3">

        {{-- Ícone --}}
        <div class="flex-shrink-0 mt-1">
            <div class="rounded-circle d-flex align-items-center justify-content-center {{ $config['bg'] }}"
                style="width: 42px; height: 42px;">
                <i class="bi {{ $config['icon'] }} {{ $config['color'] }} fs-5"></i>
            </div>
        </div>

        {{-- Conteúdo --}}
        <div class="flex-grow-1 min-w-0">
            <div class="d-flex justify-content-between align-items-start">

                {{-- Área de Texto + Badge --}}
                <div class="pe-4">
                    {{-- Badge de Prioridade --}}
                    @if($priorityBadge['show'])
                        <span class="badge rounded-pill border {{ $priorityBadge['class'] }} mb-1 fw-bold"
                            style="font-size: 0.65rem; letter-spacing: 0.5px;">
                            {{ strtoupper($priorityBadge['text']) }}
                        </span>
                    @endif

                    {{-- Mensagem --}}
                    <p class="mb-0 text-dark {{ !$notification->is_read ? 'fw-bold' : '' }} text-break"
                        style="font-size: 0.95rem; line-height: 1.4;">
                        {{ $message }}
                    </p>

                    {{-- Data --}}
                    <small class="text-muted mt-1 d-block" style="font-size: 0.75rem;">
                        {{ $notification->created_at->diffForHumans() }}
                    </small>
                </div>

                {{-- Botão Marcar como Lida--}}
                @if(!$notification->is_read)
                    <button class="btn btn-link text-muted p-0 mark-read-single position-relative" title="Marcar como lida"
                        data-id="{{ $notification->id }}" style="z-index: 10; text-decoration: none;">
                        <i class="bi bi-check2-circle fs-5 hover-primary"></i>
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Link da Notificação --}}
    <a href="{{ $link }}" class="stretched-link" style="z-index: 1;"></a>
</div>