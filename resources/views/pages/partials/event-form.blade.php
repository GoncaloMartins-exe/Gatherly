{{-- SECÇÃO 1: DETALHES PRINCIPAIS --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-card-text me-2"></i>Informações Básicas</h5>

        {{-- Título --}}
        <div class="mb-4">
            <label for="title" class="form-label fw-bold small text-uppercase text-muted">Título do Evento</label>
            <input id="title" name="title" type="text" 
                   class="form-control form-control-lg bg-light border-0 rounded-3 px-3 @error('title') is-invalid @enderror"
                   placeholder="Ex: Web Summit 2025"
                   value="{{ old('title', $event->title ?? '') }}" required>
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Descrição --}}
        <div class="mb-4">
            <label for="description" class="form-label fw-bold small text-uppercase text-muted">Descrição</label>
            <textarea id="description" name="description" rows="5"
                      class="form-control bg-light border-0 rounded-3 p-3 @error('description') is-invalid @enderror"
                      placeholder="Conta-nos tudo sobre o evento..."
                      required>{{ old('description', $event->description ?? '') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Categorias --}}
        <div class="mb-4">
            <label class="form-label fw-bold small text-uppercase text-muted d-block">Categorias</label>
            
            <div class="d-flex flex-wrap gap-2">
                @php
                    $selectedIds = old('categories', isset($event) ? $event->categories->pluck('id')->toArray() : []);
                @endphp

                @foreach($categories as $category)
                    <input type="checkbox" 
                        class="btn-check" 
                        name="categories[]" 
                        id="category-{{ $category->id }}" 
                        value="{{ $category->id }}" 
                        autocomplete="off"
                        @checked(in_array($category->id, $selectedIds))>
                    <label class="btn rounded-pill px-3 py-2 category-btn" 
                        for="category-{{ $category->id }}">
                        {{ $category->name }}
                    </label>
                @endforeach
            </div>
            
            <div class="form-text mt-2 small text-muted">
                <i class="bi bi-check-all me-1"></i> Podes selecionar múltiplas opções.
            </div>
            @error('categories')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

{{-- MÉDIA (IMAGEM) --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-image me-2"></i>Imagem de Capa</h5>

        <div class="row align-items-center">
            {{-- Área de Upload --}}
            <div class="col-md-6">
                <label for="image" class="form-label fw-bold small text-uppercase text-muted">Upload</label>
                <input type="file" 
                       class="form-control @error('image') is-invalid @enderror" 
                       id="image" 
                       name="image" 
                       accept="image/*"
                       onchange="previewCoverImage(event)">
                <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i>Formatos: JPG, PNG. Máx: 5MB.</div>
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Pré-visualização --}}
            <div class="col-md-6 text-center mt-3 mt-md-0">
                <div class="position-relative overflow-hidden rounded-3 border bg-light d-flex align-items-center justify-content-center mx-auto" 
                     style="width: 100%; height: 200px; max-width: 400px;">
                    <img id="image-preview" 
                         src="{{ isset($event) && $event->image_path ? asset('storage/' . $event->image_path) : 'https://placehold.co/800x400/e9ecef/495057?text=Pré-visualização' }}" 
                         alt="Preview" 
                         class="w-100 h-100 object-fit-cover">
                </div>
            </div>
        </div>
    </div>
</div>

{{-- DATA E LOCALIZAÇÃO --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-calendar-week me-2"></i>Quando e Onde?</h5>

        {{-- Datas --}}
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <label for="start_date" class="form-label fw-bold small text-uppercase text-muted">Início</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar-event text-primary"></i></span>
                    <input id="start_date" name="start_date" type="datetime-local"
                           class="form-control border-start-0 ps-0 @error('start_date') is-invalid @enderror"
                           value="{{ old('start_date', isset($event) ? $event->start_date->format('Y-m-d\TH:i') : '') }}" required>
                </div>
                @error('start_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="end_date" class="form-label fw-bold small text-uppercase text-muted">Fim</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar-x text-muted"></i></span>
                    <input id="end_date" name="end_date" type="datetime-local"
                           class="form-control border-start-0 ps-0 @error('end_date') is-invalid @enderror"
                           value="{{ old('end_date', isset($event) ? $event->end_date->format('Y-m-d\TH:i') : '') }}" required>
                </div>
                @error('end_date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Localização --}}
        <div>
            <label for="location" class="form-label fw-bold small text-uppercase text-muted">Localização</label>
            <div class="input-group mb-3">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-geo-alt text-danger"></i></span>
                <input id="location" name="location" type="text" 
                       class="form-control border-start-0 ps-0 @error('location') is-invalid @enderror"
                       placeholder="Pesquisa uma morada ou clica no mapa..."
                       value="{{ old('location', $event->location ?? '') }}" required>
            </div>
            @error('location')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

            {{-- Hidden Inputs --}}
            <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', $event->latitude ?? '') }}">
            <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', $event->longitude ?? '') }}">

            {{-- Mapa --}}
            <div id="map" class="rounded-3 border" style="height: 300px; width: 100%;"></div>
        </div>
    </div>
</div>

{{-- BILHETEIRA E CONFIGURAÇÕES --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-sliders me-2"></i>Configurações</h5>

        <div class="row g-4">
            {{-- Capacidade --}}
            <div class="col-md-4">
                <label for="capacity" class="form-label fw-bold small text-uppercase text-muted">Capacidade</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-people"></i></span>
                    <input id="capacity" name="capacity" type="number" min="1"
                           class="form-control border-start-0 ps-0 @error('capacity') is-invalid @enderror"
                           value="{{ old('capacity', $event->capacity ?? '') }}" required>
                </div>
                @error('capacity')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            {{-- Preço --}}
            <div class="col-md-4">
                <label for="price" class="form-label fw-bold small text-uppercase text-muted">Preço (€)</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-currency-euro text-success"></i></span>
                    <input id="price" name="price" type="number" min="0" step="0.01"
                           class="form-control border-start-0 ps-0 @error('price') is-invalid @enderror"
                           placeholder="0.00"
                           value="{{ old('price', $event->price ?? '') }}" required>
                </div>
                <div class="form-text small">Deixa a 0 para ser Gratuito.</div>
                @error('price')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            {{-- Visibilidade --}}
            <div class="col-md-4">
                <label for="visibility" class="form-label fw-bold small text-uppercase text-muted">Visibilidade</label>
                <select id="visibility" name="visibility" class="form-select @error('visibility') is-invalid @enderror" required>
                    <option value="public" @selected(old('visibility', $event->visibility ?? '') == 'public')>🌍 Público</option>
                    <option value="private" @selected(old('visibility', $event->visibility ?? '') == 'private')>🔒 Privado</option>
                </select>
                @error('visibility')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
        </div>

        <hr class="my-4 text-muted opacity-25">

        {{-- Modo de Inscrição --}}
        @php $isEditMode = isset($event) && $event->exists; @endphp
        
        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 {{ $isEditMode ? 'bg-light border' : 'bg-primary bg-opacity-10 border border-primary border-opacity-25' }}">
            <div>
                <label class="form-check-label fw-bold {{ $isEditMode ? 'text-muted' : 'text-dark' }} mb-1" for="requires_approval">
                    <i class="bi {{ $isEditMode ? 'bi-lock-fill' : 'bi-shield-check' }} me-2"></i> Aprovação Manual
                    @if($isEditMode) <span class="badge bg-secondary ms-1">Bloqueado na Edição</span> @endif
                </label>
                <p class="small text-muted mb-0 lh-sm">
                    Se ativo, terás de aceitar cada participante manualmente. <br>
                    <span class="fst-italic">Ideal para eventos privados ou exclusivos.</span>
                </p>
            </div>
            
            <div class="form-check form-switch">
                <input class="form-check-input fs-4 shadow-none" 
                       type="checkbox" role="switch" id="requires_approval" name="requires_approval" value="1"
                       @checked(old('requires_approval', $event->requires_approval ?? false))
                       @disabled($isEditMode)>
            </div>
        </div>
        @error('requires_approval')<div class="text-danger small mt-2">{{ $message }}</div>@enderror

    </div>
</div>