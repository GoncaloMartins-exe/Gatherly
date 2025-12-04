@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8"> {{-- Aumentei ligeiramente a largura para 8 para "respirar" melhor --}}
            
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="fw-bold text-dark m-0">Notificações</h2>
                
                {{-- Botão "Marcar todas" (Só aparece se houver notificações) --}}
                @if(!$attendeeNotifications->isEmpty() || !$ownerNotifications->isEmpty())
                    <button id="mark-all-btn" class="btn btn-light text-primary border-0 shadow-sm rounded-pill px-3 fw-semibold small hover-scale">
                        <i class="bi bi-check2-all me-1"></i> Marcar todas como lidas
                    </button>
                @endif
            </div>

            <ul class="nav nav-pills nav-fill mb-4 gap-3" id="notificationTabs" role="tablist" style="border: none;">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active custom-tab py-3 shadow-sm" id="attendee-tab" data-bs-toggle="tab" data-bs-target="#attendee" type="button">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="bi bi-calendar-check me-2 fs-5"></i>
                            <span class="fw-bold">Participações</span>
                            
                            {{-- Contador --}}
                            <span id="attendee-badge" class="badge bg-white text-primary ms-2 rounded-pill {{ $attendeeNotifications->where('is_read', false)->count() == 0 ? 'd-none' : '' }}">
                                {{ $attendeeNotifications->where('is_read', false)->count() }}
                            </span>
                        </div>
                    </button>
                </li>
                
                <li class="nav-item" role="presentation">
                    <button class="nav-link custom-tab py-3 shadow-sm" id="owner-tab" data-bs-toggle="tab" data-bs-target="#owner" type="button">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="bi bi-briefcase me-2 fs-5"></i>
                            <span class="fw-bold">Meus Eventos</span>
                            
                            {{-- Contador --}}
                            <span id="owner-badge" class="badge bg-white text-primary ms-2 rounded-pill {{ $ownerNotifications->where('is_read', false)->count() == 0 ? 'd-none' : '' }}">
                                {{ $ownerNotifications->where('is_read', false)->count() }}
                            </span>
                        </div>
                    </button>
                </li>
            </ul>

            <div class="card border-0 shadow rounded-4 overflow-hidden bg-white" style="min-height: 400px;">
                <div class="tab-content" id="notificationTabsContent">
                    
                    <div class="tab-pane fade show active" id="attendee" role="tabpanel">
                        @if($attendeeNotifications->isEmpty())
                            <div class="d-flex flex-column align-items-center justify-content-center py-5 h-100 mt-5">
                                <div class="bg-light rounded-circle p-4 mb-3 text-secondary bg-opacity-50">
                                    <i class="bi bi-bell-slash fs-1"></i>
                                </div>
                                <h5 class="fw-bold text-secondary">Sem notificações</h5>
                                <p class="text-muted small">Não tens novas atualizações como participante.</p>
                            </div>
                        @else
                            <div class="list-group list-group-flush" id="attendee-list">
                                @foreach($attendeeNotifications as $notification)
                                    @include('pages.partials.notification_item', ['notification' => $notification])
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="tab-pane fade" id="owner" role="tabpanel">
                        @if($ownerNotifications->isEmpty())
                            <div class="d-flex flex-column align-items-center justify-content-center py-5 h-100 mt-5">
                                <div class="bg-light rounded-circle p-4 mb-3 text-secondary bg-opacity-50">
                                    <i class="bi bi-check-circle fs-1"></i>
                                </div>
                                <h5 class="fw-bold text-secondary">Tudo em dia</h5>
                                <p class="text-muted small">Os teus eventos não têm atualizações recentes.</p>
                            </div>
                        @else
                            <div class="list-group list-group-flush" id="owner-list">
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
</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/notifications.js') }}"></script>
@endpush