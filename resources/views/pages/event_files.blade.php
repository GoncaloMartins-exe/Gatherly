@extends('layouts.app')

@section('title', 'Ficheiros - ' . $event->title)

@section('content')

    {{-- ALERTS DE SUCESSO/ERRO --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="bi bi-x-octagon-fill me-2 fs-5"></i>
                <h6 class="mb-0 fw-bold">Não foi possível carregar o ficheiro:</h6>
            </div>
            <ul class="mb-0 small ps-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- CABEÇALHO --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('events.show', $event->id) }}" class="text-decoration-none text-muted small fw-bold mb-1 d-block">
                <i class="bi bi-arrow-left"></i> Voltar ao Evento
            </a>
            <h2 class="fw-bold">Ficheiros do Evento</h2>
        </div>
        
        {{-- Botão de Ação --}}
        @can('uploadFiles', $event)
            <button type="button" class="btn btn-primary rounded-pill fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-cloud-upload me-1"></i> Partilhar Ficheiro
            </button>
        @else
            @if($event->status === 'cancelled')
                <span class="badge bg-danger p-2">
                    <i class="bi bi-x-circle me-1"></i> Evento Cancelado
                </span>
            @endif
        @endcan
    </div>

    {{-- TABS DE NAVEGAÇÃO --}}
    <ul class="nav nav-pills mb-4 gap-2" id="filesTab" role="tablist">
        
        {{-- Organizador --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill d-flex align-items-center" id="owner-tab" data-bs-toggle="pill" data-bs-target="#owner-files"
                type="button" role="tab">
                <i class="bi bi-star-fill me-2 text-warning"></i>
                Do Organizador
                <span class="badge bg-secondary ms-2 rounded-pill">{{ $ownerFiles->count() }}</span>
            </button>
        </li>

        {{-- Participantes --}}
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill d-flex align-items-center" id="attendee-tab" data-bs-toggle="pill" data-bs-target="#attendee-files" 
                type="button" role="tab">
                <i class="bi bi-people-fill me-2"></i>
                Dos Participantes
                <span class="badge bg-secondary ms-2 rounded-pill">{{ $attendeeFiles->count() }}</span>
            </button>
        </li>
    </ul>

    {{-- CONTEÚDO DAS TABS --}}
    <div class="tab-content" id="filesTabContent">
        
        {{-- FICHEIROS DO OWNER --}}
        <div class="tab-pane fade show active" id="owner-files" role="tabpanel">
            @if($ownerFiles->isEmpty())
                <div class="text-center py-5 border rounded-4 bg-light">
                    <i class="bi bi-folder2-open display-4 text-muted mb-3 opacity-50"></i>
                    <p class="text-muted mb-0">O organizador ainda não partilhou ficheiros.</p>
                </div>
            @else
                @include('pages.partials.file_grid', ['files' => $ownerFiles])
            @endif
        </div>

        {{-- FICHEIROS DOS PARTICIPANTES --}}
        <div class="tab-pane fade" id="attendee-files" role="tabpanel">
            @if($attendeeFiles->isEmpty())
                <div class="text-center py-5 border rounded-4 bg-light">
                    <i class="bi bi-cloud-slash display-4 text-muted mb-3 opacity-50"></i>
                    <p class="text-muted mb-0">Nenhum participante partilhou ficheiros ainda.</p>
                    <small class="text-muted">Sê o primeiro a partilhar!</small>
                </div>
            @else
                @include('pages.partials.file_grid', ['files' => $attendeeFiles])
            @endif
        </div>
    </div>

    {{-- POP UP DE UPLOAD --}}
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow border-0">
                
                {{-- 1. Header --}}
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Carregar Novo Ficheiro</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- 2. Body --}}
                <div class="modal-body">
                    <form id="uploadForm" action="{{ route('events.files.store', $event->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="fileName" class="form-label fw-bold small text-uppercase text-muted">Nome do Ficheiro</label>
                            <input type="text" class="form-control bg-light border-0" id="fileName" name="name" placeholder="Ex: Menu do Jantar" required>
                        </div>
                        <div class="mb-3">
                            <label for="fileInput" class="form-label fw-bold small text-uppercase text-muted">Ficheiro</label>
                            <input type="file" class="form-control" id="fileInput" name="file" required>
                            <div class="form-text small">Aceita imagens, PDF e docs (Max 10MB).</div>
                        </div>
                    </form>
                </div>

                {{-- 3. Footer --}}
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                    
                    <button type="submit" form="uploadForm" class="btn btn-primary rounded-pill px-4 fw-bold">
                        Carregar
                    </button>
                </div>

            </div>
        </div>
    </div>

@endsection