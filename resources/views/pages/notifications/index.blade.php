@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h3 class="fw-bold text-dark m-0">Notificações</h3>
            </div>

            <ul class="nav nav-pills nav-fill mb-3 bg-white p-1 rounded-3 shadow-sm border" id="notificationTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-2 fw-semibold small py-2" id="attendee-tab" data-bs-toggle="tab" data-bs-target="#attendee" type="button">
                        <i class="bi bi-calendar-event me-2"></i>Participações
                        @if($count = $attendeeNotifications->where('is_read', false)->count())
                            <span class="badge bg-danger ms-1 rounded-pill">{{ $count }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-2 fw-semibold small py-2" id="owner-tab" data-bs-toggle="tab" data-bs-target="#owner" type="button">
                        <i class="bi bi-briefcase me-2"></i>Meus Eventos
                        @if($count = $ownerNotifications->where('is_read', false)->count())
                            <span class="badge bg-danger ms-1 rounded-pill">{{ $count }}</span>
                        @endif
                    </button>
                </li>
            </ul>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="tab-content" id="notificationTabsContent">
                    
                    <div class="tab-pane fade show active" id="attendee" role="tabpanel">
                        @if($attendeeNotifications->isEmpty())
                            <div class="text-center py-5">
                                <div class="bg-light rounded-circle d-inline-flex p-3 mb-3 text-muted">
                                    <i class="bi bi-bell-slash fs-1"></i>
                                </div>
                                <p class="text-muted fw-medium">Sem notificações recentes.</p>
                            </div>
                        @else
                            <div class="list-group list-group-flush">
                                @foreach($attendeeNotifications as $notification)
                                    @include('pages.partials.notification_item', ['notification' => $notification])
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="tab-pane fade" id="owner" role="tabpanel">
                        @if($ownerNotifications->isEmpty())
                            <div class="text-center py-5">
                                <div class="bg-light rounded-circle d-inline-flex p-3 mb-3 text-muted">
                                    <i class="bi bi-check2-all fs-1"></i>
                                </div>
                                <p class="text-muted fw-medium">Tudo atualizado nos teus eventos.</p>
                            </div>
                        @else
                            <div class="list-group list-group-flush">
                                @foreach($ownerNotifications as $notification)
                                    @include('pages.partials.notification_item', ['notification' => $notification])
                                @endforeach
                            </div>
                        @endif
                    </div>

                </div>
            </div> </div>
    </div>
</div>

<style>
    .notification-hover:hover {
        background-color: #f8f9fa !important;
        cursor: pointer;
    }
    .hover-primary:hover {
        color: var(--bs-primary) !important;
    }
</style>
@endsection