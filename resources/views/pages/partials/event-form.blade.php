{{-- Título --}}
<div class="mb-3">
    <label for="title" class="form-label">Título do Evento</label>
    <input id="title" name="title" type="text" 
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $event->title ?? '') }}" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>


{{-- Categorias  --}}
<div class="mb-4">
    <label class="form-label d-block">Categorias <span class="text-muted small">(Seleciona pelo menos uma)</span></label>
    <div class="d-flex flex-wrap gap-2">
        @php
            $selectedIds = old('categories', isset($event) ? $event->categories->pluck('id')->toArray() : []);
        @endphp

        @foreach($categories as $category)
            <input type="checkbox" class="btn-check" name="categories[]" 
                   id="category-{{ $category->id }}" value="{{ $category->id }}" autocomplete="off"
                   @checked(in_array($category->id, $selectedIds))>
            <label class="btn btn-outline-primary rounded-pill px-3" for="category-{{ $category->id }}">
                {{ $category->name }}
            </label>
        @endforeach
    </div>
    @error('categories')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
</div>

{{-- Descrição --}}
<div class="mb-3">
    <label for="description" class="form-label">Descrição</label>
    <textarea id="description" name="description" rows="5"
              class="form-control @error('description') is-invalid @enderror"
              required>{{ old('description', $event->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

{{-- Datas --}}
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="start_date" class="form-label">Início</label>
        <input id="start_date" name="start_date" type="datetime-local"
               class="form-control @error('start_date') is-invalid @enderror"
               value="{{ old('start_date', isset($event) ? $event->start_date->format('Y-m-d\TH:i') : '') }}" required>
        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="end_date" class="form-label">Fim</label>
        <input id="end_date" name="end_date" type="datetime-local"
               class="form-control @error('end_date') is-invalid @enderror"
               value="{{ old('end_date', isset($event) ? $event->end_date->format('Y-m-d\TH:i') : '') }}" required>
        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

{{-- Localização --}}
<div class="mb-3">
    <label for="location" class="form-label">Localização</label>
    <input id="location" name="location" type="text"
           class="form-control @error('location') is-invalid @enderror"
           value="{{ old('location', $event->location ?? '') }}" required>
    @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

{{-- Visibilidade --}}
<div class="mb-3">
    <label for="visibility" class="form-label">Visibilidade</label>
    <select id="visibility" name="visibility" class="form-select @error('visibility') is-invalid @enderror" required>
        <option value="public" @selected(old('visibility', $event->visibility ?? '') == 'public')>Público</option>
        <option value="private" @selected(old('visibility', $event->visibility ?? '') == 'private')>Privado</option>
    </select>
    @error('visibility')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

{{-- Capacidade e Preço --}}
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="capacity" class="form-label">Capacidade</label>
        <input id="capacity" name="capacity" type="number" min="1"
               class="form-control @error('capacity') is-invalid @enderror"
               value="{{ old('capacity', $event->capacity ?? 1) }}" required>
        @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Preço (€)</label>
        <input id="price" name="price" type="number" min="0" step="0.01"
               class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $event->price ?? 0) }}" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

{{-- Definições de Inscrição --}}
<div class="mb-4">
    <div class="card border-primary border-opacity-25 bg-primary bg-opacity-10">
        <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <label class="form-check-label fw-bold cursor-pointer text-dark" for="requires_approval">
                    <i class="bi bi-person-check-fill me-2 text-primary"></i>Modo de Inscrição
                </label>
                <div class="text-muted small mt-1" style="line-height: 1.4;">
                    <strong>Ativo:</strong> Tens de aprovar manualmente cada participante. <br>
                    <span class="text-primary fst-italic">
                        (Se o evento for pago, o utilizador só recebe o link de pagamento <u>após</u> a tua aprovação).
                    </span>
                    <br>
                    <strong>Inativo:</strong> Entrada imediata.
                </div>
            </div>
            
            {{-- Switch --}}
            <div class="form-check form-switch ms-3">
                <input class="form-check-input fs-3 cursor-pointer shadow-sm" type="checkbox" role="switch"
                    id="requires_approval" name="requires_approval" value="1"
                    @checked(old('requires_approval', $event->requires_approval ?? false))>
            </div>
        </div>
    </div>
    @error('requires_approval')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
</div>