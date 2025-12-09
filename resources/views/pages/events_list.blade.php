@extends('layouts.app')

@section('title', 'Eventos - Gatherly')

@section('content')

    {{-- PESQUISA --}}
    <div class="row mb-5 justify-content-center">
        <div class="col-lg-8 text-center">
            <h2 class="display-6 fw-bold mb-4 ls-tight">Descobrir Eventos</h2>
            
            <div class="position-relative mx-auto" style="max-width: 700px;">
                <form action="{{ route('events.index') }}" method="GET" class="d-flex gap-2">
                    @foreach(request()->except(['query', 'location', 'page']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach

                    {{-- Barra de Pesquisa Principal --}}
                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden border flex-grow-1">
                        <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="query" 
                               class="form-control border-0 ps-2" 
                               placeholder="Pesquisar eventos..." 
                               value="{{ $searchQuery ?? '' }}">
                    </div>

                    {{-- Campo de Localização --}}
                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden border w-auto" style="min-width: 200px;">
                         <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-geo-alt text-danger"></i></span>
                         <input type="text" name="location" 
                                class="form-control border-0 ps-2" 
                                placeholder="Localização" 
                                value="{{ $locationQuery ?? '' }}">
                    </div>
                    
                    <button class="btn btn-dark rounded-circle shadow-sm" type="submit" style="width: 50px; height: 50px;">
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-5">
        
        {{-- COLUNA ESQUERDA: FILTROS --}}
        <div class="col-lg-3">
            <div class="sticky-top" style="top: 100px; z-index: 1;">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-sliders me-2"></i> Filtros</h5>
                    @if(request()->anyFilled(['category', 'price', 'date', 'min_price', 'max_price']))
                        <a href="{{ route('events.index', request()->only(['query', 'location'])) }}" class="text-decoration-none small text-danger fw-bold">
                            Limpar
                        </a>
                    @endif
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <form action="{{ route('events.index') }}" method="GET" id="filtersForm">
                            @if($searchQuery) <input type="hidden" name="query" value="{{ $searchQuery }}"> @endif
                            @if($locationQuery) <input type="hidden" name="location" value="{{ $locationQuery }}"> @endif
                            @if($sortOption) <input type="hidden" name="sort" value="{{ $sortOption }}"> @endif

                            {{-- 0. Estado do Evento --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-uppercase text-secondary ls-1">Estado</label>
                                <div class="d-flex flex-column gap-2">
                                    <label class="form-check-label d-flex align-items-center p-2 rounded-3 hover-bg-light cursor-pointer">
                                        <input class="form-check-input me-2" type="radio" name="status" value="all" 
                                            {{ $statusFilter === 'all' ? 'checked' : '' }} 
                                            onchange="this.form.submit()">
                                        <span class="small">Todos</span>
                                    </label>

                                    <label class="form-check-label d-flex align-items-center p-2 rounded-3 hover-bg-light cursor-pointer">
                                        <input class="form-check-input me-2" type="radio" name="status" value="active" 
                                            {{ $statusFilter === 'active' ? 'checked' : '' }} 
                                            onchange="this.form.submit()">
                                        <span class="small"><i class="bi bi-calendar-check text-success me-1"></i> Ativos</span>
                                    </label>

                                    <label class="form-check-label d-flex align-items-center p-2 rounded-3 hover-bg-light cursor-pointer">
                                        <input class="form-check-input me-2" type="radio" name="status" value="cancelled" 
                                            {{ $statusFilter === 'cancelled' ? 'checked' : '' }} 
                                            onchange="this.form.submit()">
                                        <span class="small"><i class="bi bi-x-circle text-danger me-1"></i> Cancelados</span>
                                    </label>
                                </div>
                            </div>

                            {{-- 1. Categoria --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-uppercase text-secondary ls-1">Categoria</label>
                                <select class="form-select bg-light border-0 rounded-3 py-2" name="category" onchange="this.form.submit()">
                                    <option value="">Todas as Categorias</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ $categoryFilter == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- 2. Data --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-uppercase text-secondary ls-1">Data</label>
                                <input type="date" name="date" 
                                       class="form-control bg-light border-0 rounded-3 py-2 cursor-pointer" 
                                       value="{{ $dateFilter }}" 
                                       onchange="this.form.submit()">
                            </div>

                            {{-- 3. Preço --}}
                            <div class="mb-2">
                                <label class="form-label fw-bold small text-uppercase text-secondary ls-1">Preço</label>
                                <div class="d-flex flex-column gap-2">
                                    <label class="form-check-label d-flex align-items-center p-2 rounded-3 hover-bg-light cursor-pointer">
                                        <input class="form-check-input me-2" type="radio" name="price" value="" 
                                               {{ !$priceFilter ? 'checked' : '' }} 
                                               onchange="document.getElementById('filtersForm').submit()">
                                        <span class="small">Qualquer Preço</span>
                                    </label>

                                    <label class="form-check-label d-flex align-items-center p-2 rounded-3 hover-bg-light cursor-pointer">
                                        <input class="form-check-input me-2" type="radio" name="price" value="free" 
                                               {{ $priceFilter === 'free' ? 'checked' : '' }} 
                                               onchange="document.getElementById('filtersForm').submit()">
                                        <span class="small">Gratuito</span>
                                    </label>

                                    <label class="form-check-label d-flex align-items-center p-2 rounded-3 hover-bg-light cursor-pointer">
                                        <input class="form-check-input me-2" type="radio" name="price" value="paid" id="pricePaid"
                                               {{ $priceFilter === 'paid' ? 'checked' : '' }} 
                                               onchange="togglePriceInputs()">
                                        <span class="small">Pago</span>
                                    </label>
                                </div>

                                {{-- Inputs Min/Max --}}
                                <div id="price-range-inputs" class="mt-3 p-3 bg-white border rounded-3 shadow-sm" 
                                     style="display: {{ $priceFilter === 'paid' ? 'block' : 'none' }};">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-5">
                                            <input type="number" name="min_price" class="form-control form-control-sm bg-light" 
                                                   value="{{ $minPrice }}" min="0" placeholder="Min €">
                                        </div>
                                        <div class="col-2 text-center text-muted">-</div>
                                        <div class="col-5">
                                            <input type="number" name="max_price" class="form-control form-control-sm bg-light" 
                                                   value="{{ $maxPrice }}" min="0" placeholder="Max €">
                                        </div>
                                        <div class="col-12 mt-2">
                                            {{-- Botão para aplicar o filtro de preço --}}
                                            <button type="submit" class="btn btn-sm btn-dark w-100 rounded-pill">Aplicar Preço</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- COLUNA DIREITA --}}
        <div class="col-lg-9">
            
            {{-- Barra de Topo --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="text-muted small fw-bold">
                    {{ $events->total() }} resultados encontrados
                </span>

                {{-- Dropdown de Ordenação --}}
                <div class="d-flex align-items-center">
                    <label for="sort" class="me-2 small text-muted">Ordenar por:</label>
                    <select class="form-select form-select-sm border-0 bg-white shadow-sm rounded-pill" 
                            style="width: auto;" 
                            onchange="updateSort(this.value)">
                        <option value="date_asc" {{ $sortOption == 'date_asc' ? 'selected' : '' }}>Data (Próximos)</option>
                        <option value="date_desc" {{ $sortOption == 'date_desc' ? 'selected' : '' }}>Data (Distantes)</option>
                        <option value="created_desc" {{ $sortOption == 'created_desc' ? 'selected' : '' }}>Recentes</option>
                        <option value="price_asc" {{ $sortOption == 'price_asc' ? 'selected' : '' }}>Preço (Menor)</option>
                        <option value="price_desc" {{ $sortOption == 'price_desc' ? 'selected' : '' }}>Preço (Maior)</option>
                    </select>
                </div>
            </div>

            {{-- Tags de Filtros Ativos --}}
            @if($searchQuery || $locationQuery || $categoryFilter)
                <div class="mb-4 d-flex flex-wrap gap-2">
                    @if($searchQuery)
                        <span class="badge rounded-pill bg-dark text-white fw-normal px-3 py-2">
                            "{{ $searchQuery }}" <a href="{{ route('events.index', request()->except('query')) }}" class="text-white ms-2"><i class="bi bi-x"></i></a>
                        </span>
                    @endif
                    @if($locationQuery)
                        <span class="badge rounded-pill bg-danger text-white fw-normal px-3 py-2">
                            <i class="bi bi-geo-alt-fill me-1"></i> {{ $locationQuery }} <a href="{{ route('events.index', request()->except('location')) }}" class="text-white ms-2"><i class="bi bi-x"></i></a>
                        </span>
                    @endif
                </div>
            @endif

            {{-- Grelha de Eventos --}}
            <div class="row g-4">
                @forelse($events as $event)
                     <div class="col-12 col-md-6 col-lg-4 d-flex flex-column">
                        <x-event_card :event="$event" />
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card border-0 bg-light rounded-4 py-5 text-center">
                            <div class="card-body">
                                <div class="mb-3 text-muted opacity-50">
                                    <i class="bi bi-search" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="fw-bold">Nenhum evento encontrado</h5>
                                <p class="text-muted mb-4">Tenta ajustar os filtros ou pesquisar por outros termos.</p>
                                <a href="{{ route('events.index') }}" class="btn btn-outline-dark rounded-pill px-4">
                                    Limpar Filtros
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Paginação --}}
            <div class="mt-5 d-flex justify-content-center">
                {{ $events->links() }}
            </div>
        </div>
    </div>
@endsection