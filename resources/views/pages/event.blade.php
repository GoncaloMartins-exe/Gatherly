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
        <form action="{{ route('poll.store', $event->id) }}" method="POST">
            @csrf
            <h3>Create a Poll</h3>

            <label>Poll Question:</label>
            <input type="text" name="content" required>

            <label>Options (at least 2):</label>
            <input type="text" name="options[]" required>
            <input type="text" name="options[]" required>

            <button type="button" onclick="addOption()">Add Option</button>

            <div id="extra-options"></div>

            <button type="submit">Create Poll</button>
        </form>

        <script>
            function addOption() {
                const div = document.getElementById('extra-options');
                div.innerHTML += '<input type="text" name="options[]" required>';
            }
        </script>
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