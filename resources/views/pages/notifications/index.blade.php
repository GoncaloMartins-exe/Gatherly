@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <h2 class="mb-4 fw-bold text-secondary">As tuas Notificações</h2>

            <!-- Tabs de Navegação -->
            <ul class="nav nav-tabs nav-fill mb-4" id="notificationTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold" id="attendee-tab" data-bs-toggle="tab" data-bs-target="#attendee" type="button" role="tab" aria-controls="attendee" aria-selected="true">
                        <i class="bi bi-calendar-check me-2"></i>Participações
                        <span class="badge bg-secondary ms-2">{{ $attendeeNotifications->where('is_read', false)->count() ?: '' }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" id="owner-tab" data-bs-toggle="tab" data-bs-target="#owner" type="button" role="tab" aria-controls="owner" aria-selected="false">
                        <i class="bi bi-briefcase me-2"></i>Meus Eventos
                        <span class="badge bg-secondary ms-2">{{ $ownerNotifications->where('is_read', false)->count() ?: '' }}</span>
                    </button>
                </li>
            </ul>

            <!-- Conteúdo das Tabs -->
            <div class="tab-content" id="notificationTabsContent">
                
                <!-- TAB 1: Attendee -->
                <div class="tab-pane fade show active" id="attendee" role="tabpanel" aria-labelledby="attendee-tab">
                    @if($attendeeNotifications->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-bell-slash fs-1"></i>
                            <p class="mt-2">Não tens notificações como participante.</p>
                        </div>
                    @else
                        <div class="list-group">
                            @foreach($attendeeNotifications as $notification)
                                @include('pages.partials.notification_item', ['notification' => $notification])
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- TAB 2: Owner -->
                <div class="tab-pane fade" id="owner" role="tabpanel" aria-labelledby="owner-tab">
                    @if($ownerNotifications->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-clipboard-check fs-1"></i>
                            <p class="mt-2">Tudo calmo nos teus eventos.</p>
                        </div>
                    @else
                        <div class="list-group">
                            @foreach($ownerNotifications as $notification)
                                @include('pages.partials.notification_item', ['notification' => $notification])
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection