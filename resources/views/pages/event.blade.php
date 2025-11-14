@extends('layouts.app')

{{-- O $event->title vem do Controller --}}
@section('title', $event->title . ' - Gatherly')

@section('content')

    {{-- Mensagem de Sucesso  --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif


    @if(Auth::id() == $event->creator_id)
        <div id="createPollForm" class="mt-5">

            <form action="{{ route('poll.store', $event->id) }}" method="POST">
                @csrf
                <h3>Criar Enquete</h3>

                <label>Pergunta:</label>
                <input class="form-control mb-2" type="text" name="content" required>

                <label>Opções (mínimo 2):</label>
                <input class="form-control mb-2" type="text" name="options[]" required>
                <input class="form-control mb-2" type="text" name="options[]" required>

                <button type="button" class="btn btn-secondary mb-3" onclick="addOption()">Adicionar Opção</button>

                <div id="extra-options"></div>

                <button type="submit" class="btn btn-success mt-3">Criar Enquete</button>
            </form>

            <script>
                function addOption() {
                    const div = document.getElementById('extra-options');
                    div.innerHTML += '<input class="form-control mb-2" type="text" name="options[]" required>';
                }
            </script>

        </div>
    @endif


    <div class="row g-4"> 


        {{-- COLUNA ESQUERDA (Principal) --}}
        <div class="col-lg-8">
            
            {{-- Título do Evento --}}
            <h2 class="mb-3">{{ $event->title }}</h2>

            {{-- Card da Descrição --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title">Descrição</h5>
                    <p class="card-text" style="white-space: pre-wrap;">{{ $event->description }}</p>
                </div>
            </div>

            {{-- Card dos Comentários --}}
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title">Comentários (A implementar)</h5>
                    <p class="card-text">...</p>
                </div>
            </div>

        </div>


        {{-- COLUNA DIREITA (Sidebar)  --}}
        <div class="col-lg-4">
            
            {{-- Card de Detalhes --}}
            <div class="card shadow-sm border-0 sticky-top" style="top: 2rem;">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">Detalhes do Evento</h5>
                    
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <strong>Organizador:</strong>
                            <span>{{ $event->creator->name ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <strong>Preço:</strong>
                            <span>{{ $event->price > 0 ? $event->price . ' €' : 'Gratuito' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <strong>Capacidade:</strong>
                            <span>{{ $event->capacity }} pessoas</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <strong>Visibilidade:</strong>
                            <span class="text-capitalize">{{ $event->visibility }}</span>
                        </li>
                    </ul>

                    <hr class="my-3">

                    <h6 class="text-muted">Quando</h6>
                    <p class="mb-2">{{ $event->start_date->format('d/m/Y, \à\s H:i') }}</p>

                    <h6 class="text-muted">Onde</h6>
                    <p>{{ $event->location }}</p>

                    {{-- Botão de Ação --}}
                    <div class="d-grid mt-4">
                        <a href="#" class="btn btn-primary btn-lg">(A implementar: Juntar-se)</a>
                    </div>

                    @if(Auth::id() == $event->creator_id)
                        <div class="d-grid mt-3">
                            <a href="#createPollForm" class="btn btn-warning btn-lg">Criar Enquete</a>
                        </div>
                    @endif

                    {{-- Botão de Eliminar (apenas admins) --}}
                    @can('delete', $event)
                        <div class="d-grid mt-2">
                            <form action="{{ route('events.destroy', ['id' => $event->id]) }}" method="POST" onsubmit="return confirm('Tens a certeza que queres eliminar este evento?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-lg">Eliminar Evento</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>
            
        </div>
    </div>
@endsection