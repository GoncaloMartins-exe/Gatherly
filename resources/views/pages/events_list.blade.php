@extends('layouts.app')

@section('title', 'Eventos - Gatherly')

@section('content')

    {{--PESQUISA --}}
    <div class="row mb-5 justify-content-center">
        <div class="col-lg-8 text-center">
            <h2 class="display-6 fw-bold mb-4 ls-tight">Descobrir Eventos</h2>
            
            <div class="position-relative mx-auto" style="max-width: 600px;">
                <form action="{{ route('events.index') }}" method="GET">
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    @if(request('price')) <input type="hidden" name="price" value="{{ request('price') }}"> @endif
                    @if(request('date')) <input type="hidden" name="date" value="{{ request('date') }}"> @endif

                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-white border-0 ps-1"></span>
                        <input type="text" name="query" id="main-search-input" 
                               class="form-control border-0 ps-2" 
                               placeholder="O que procuras?" 
                               value="{{ $searchQuery ?? '' }}" autocomplete="off">
                        <button class="btn btn-dark px-4 fw-bold border-0" type="submit">Pesquisar</button>
                    </div>
                </form>
                {{-- Sugestões AJAX --}}
                <div id="main-search-suggestions" 
                     class="list-group position-absolute w-100 shadow-lg mt-2 rounded-3 border-0 overflow-hidden text-start" 
                     style="z-index: 1000; display: none;"></div>
            </div>
        </div>
    </div>

    <div class="row g-5">
        
        {{-- COLUNA ESQUERDA: FILTROS --}}
        <div class="col-lg-3">
            <div class="sticky-top" style="top: 100px; z-index: 1;">
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-sliders me-2"></i> Filtros</h5>
                    @if($categoryFilter || $priceFilter || $dateFilter || $searchQuery)
                        <a href="{{ route('events.index') }}" class="text-decoration-none small text-danger fw-bold">
                            Limpar
                        </a>
                    @endif
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <form action="{{ route('events.index') }}" method="GET" id="filtersForm">
                            @if($searchQuery) <input type="hidden" name="query" value="{{ $searchQuery }}"> @endif

                            {{-- 1. Categoria --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-uppercase text-secondary ls-1">Categoria</label>
                                <select class="form-select bg-light border-0 rounded-3 py-2" name="category" onchange="this.form.submit()">
                                    <option value="">Todas</option>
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
    
                                {{-- Input de Data --}}
                                <input type="date" 
                                    name="date" 
                                    class="form-control bg-light border-0 rounded-3 py-2 cursor-pointer" 
                                    value="{{ $dateFilter }}" 
                                    onchange="this.form.submit()">
                                @if($dateFilter)
                                    <div class="mt-1 text-end">
                                        <a href="{{ route('events.index', request()->except('date')) }}" class="text-decoration-none text-danger small fw-bold">
                                            <i class="bi bi-x"></i> Limpar Data
                                        </a>
                                    </div>
                                @endif
                            </div>

                            {{-- 3. Preço --}}
                            <div class="mb-2">
                                <label class="form-label fw-bold small text-uppercase text-secondary ls-1">Preço</label>
                                <div class="d-flex flex-column gap-2">
                                    <label class="form-check-label d-flex align-items-center p-2 rounded-3 hover-bg-light cursor-pointer">
                                        <input class="form-check-input me-2" type="radio" name="price" value="" id="priceAll" 
                                               {{ !$priceFilter ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="small">Todos</span>
                                    </label>
                                    <label class="form-check-label d-flex align-items-center p-2 rounded-3 hover-bg-light cursor-pointer">
                                        <input class="form-check-input me-2" type="radio" name="price" value="free" id="priceFree" 
                                               {{ $priceFilter === 'free' ? 'checked' : '' }} onchange="this.form.submit()">
                                        <span class="small">Gratuito</span>
                                    </label>
                                    <label class="form-check-label d-flex align-items-center p-2 rounded-3 hover-bg-light cursor-pointer">
                                        <input class="form-check-input me-2" type="radio" name="price" value="paid" id="pricePaid" 
                                               {{ $priceFilter === 'paid' ? 'checked' : '' }} onchange="togglePriceInputs()">
                                        <span class="small">Pago</span>
                                    </label>
                                </div>

                                {{-- Inputs de Faixa de Preço --}}
                                <div id="price-range-inputs" class="mt-3 p-3 bg-light rounded-3" 
                                     style="display: {{ $priceFilter === 'paid' ? 'block' : 'none' }};">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-5">
                                            <input type="number" name="min_price" class="form-control form-control-sm border-0" 
                                                   value="{{ $minPrice }}" min="0" placeholder="Min" onchange="document.getElementById('filtersForm').submit()">
                                        </div>
                                        <div class="col-2 text-center text-muted">-</div>
                                        <div class="col-5">
                                            <input type="number" name="max_price" class="form-control form-control-sm border-0" 
                                                   value="{{ $maxPrice }}" min="0" placeholder="Max" onchange="document.getElementById('filtersForm').submit()">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- COLUNA DIREITA: RESULTADOS --}}
        <div class="col-lg-9">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0 text-dark">Resultados</h5>
                <span class="text-muted small">
                    {{ $events->total() }} evento(s) encontrado(s)
                </span>
            </div>

            {{-- TAGS DE PESQUISA ATIVA --}}
            @if($searchQuery)
                <div class="mb-4">
                    <span class="badge rounded-pill bg-dark text-white fw-normal px-3 py-2">
                        Pesquisa: "{{ $searchQuery }}" 
                        <a href="{{ route('events.index', request()->except('query')) }}" class="text-white ms-2 text-decoration-none">
                            <i class="bi bi-x-circle-fill"></i>
                        </a>
                    </span>
                </div>
            @endif

            <div class="row g-4">
                @forelse($events as $event)
                     <div class="col-12 col-md-6 col-lg-4 d-flex flex-column">
                        {{-- O teu componente de cartão já é bonito, mantemos --}}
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

            {{-- PAGINAÇÃO --}}
            <div class="mt-5 d-flex justify-content-center">
                {{ $events->links() }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/search.js') }}"></script>
@endpush