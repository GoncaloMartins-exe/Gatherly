@if($files->isEmpty())
    <div class="text-center py-5 bg-light rounded border border-dashed">
        <i class="bi bi-folder-x fs-1 text-muted mb-3 d-block"></i>
        <p class="text-muted">{{ $emptyMessage }}</p>
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        @foreach($files as $file)
            <div class="col">
                <div class="card h-100 shadow-sm file-card">
                    {{-- Preview Visual --}}
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center overflow-hidden position-relative" style="height: 160px;">
                        @if($file->isImage())
                            <img src="{{ $file->getUrl() }}" class="w-100 h-100 object-fit-cover" alt="{{ $file->name }}">
                        @else
                            <i class="bi bi-file-earmark-text display-4 text-secondary opacity-50"></i>
                        @endif
                        
                        <a href="{{ $file->getUrl() }}" target="_blank" class="stretched-link"></a>
                    </div>

                    {{-- Info do Ficheiro --}}
                    <div class="card-body p-3">
                        <h6 class="card-title text-truncate fw-bold mb-1" title="{{ $file->name }}">
                            {{ $file->name }}
                        </h6>
                        <div class="d-flex align-items-center small text-muted mb-2">
                            <i class="bi bi-person-circle me-1"></i> 
                            {{ $file->uploader ? $file->uploader->name : 'Desconhecido' }}
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-light text-secondary border">
                                {{ $file->uploaded_at->format('d/m/Y') }}
                            </span>
                            
                            {{-- Botão de Download --}}
                            <a href="{{ $file->getUrl() }}" download class="btn btn-sm btn-outline-secondary position-relative z-2">
                                <i class="bi bi-download"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif