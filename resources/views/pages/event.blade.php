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
                    <h5 class="card-title">Comentários</h5>
                    @auth
                        @php
                            $isConfirmedAttendee = $event->attendees()
                                ->where('user_id', Auth::id())
                                ->wherePivot('status', 'confirmed')
                                ->exists();
                        @endphp

                        @if($isConfirmedAttendee)
                            <form id="commentForm" action="{{ route('events.comments.store', $event->id) }}" method="POST">
                                @csrf
                                <div class="d-flex align-items-center">
                                    @php
                                        $user = Auth::user();
                                        $placeholder = 'https://placehold.co/40x40/666/fff?text=' . strtoupper(substr($user->name, 0, 1));
                                        $src = $user->profile_picture ? $user->profile_picture : $placeholder;
                                    @endphp

                                    <img src="{{ $src }}" alt="Foto" width="30" height="30" class="rounded-circle ms-2" style="object-fit: cover;">

                                    <textarea id="commentBox"
                                            name="content"
                                            class="form-control ms-2"
                                            placeholder="Adicione um comentário"
                                            rows="1"
                                            style="border: none; box-shadow: none; outline: none; resize: none;"></textarea>
                                </div>

                                <div id="commentButtons" class="align-items-center justify-content-end gap-2 mt-3" style="display: none;">
                                    <button type="button"
                                            id="cancelarBtn"
                                            class="btn btn-sm"
                                            style="background: transparent; border: none; transition: background 0.2s;">
                                        Cancelar
                                    </button>

                                    <button type="submit"
                                            id="comentarBtn"
                                            class="btn btn-sm"
                                            disabled
                                            style="background: #ccc; color: white; transition: background 0.2s;">
                                        Comentar
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="alert alert-info">
                                Apenas participantes confirmados podem comentar neste evento.
                            </div>
                        @endif
                    @else
                        <p class="text-muted">
                            <a href="{{ route('login') }}">Inicie sessão</a> para comentar.
                        </p>
                    @endauth

                    <hr class="my-4">

                    {{-- Lista de Comentários --}}
                    <div id="commentsList">
                        @forelse($event->comments()->with('user')->orderBy('created_at', 'desc')->get() as $comment)
                            <div class="d-flex mb-3">
                                @php
                                    $commenterPic = $comment->user 
                                        ? ($comment->user->profile_picture ?: 'https://placehold.co/40x40/666/fff?text=' . strtoupper(substr($comment->user->name, 0, 1)))
                                        : 'https://placehold.co/40x40/666/fff?text=U';
                                @endphp
                                
                                <img src="{{ $commenterPic }}" 
                                    alt="Foto" 
                                    width="40" 
                                    height="40" 
                                    class="rounded-circle me-3" 
                                    style="object-fit: cover;">
                                
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-1">
                                        <strong class="me-2">{{ $comment->user->name ?? 'Utilizador removido' }}</strong>
                                        <small class="text-muted">{{ $comment->created_at->locale('pt')->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0" style="white-space: pre-wrap;">{{ $comment->content }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center">Ainda não há comentários. Seja o primeiro a comentar!</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <script>
                const textarea = document.getElementById('commentBox');
                const btns = document.getElementById('commentButtons');
                const comentarBtn = document.getElementById('comentarBtn');
                const cancelarBtn = document.getElementById('cancelarBtn');

                if (textarea && btns && comentarBtn && cancelarBtn) {
                    // Garantir que ao entrar na página os botões estão ocultos
                    btns.style.display = 'none';

                    // Mostrar botões quando clicar no textarea
                    textarea.addEventListener('focus', () => {
                        btns.style.display = 'flex';
                    });

                    // Atualizar estado do botão "Comentar" conforme digita
                    textarea.addEventListener('input', () => {
                        const hasText = textarea.value.trim().length > 0;

                        if (hasText) {
                            comentarBtn.disabled = false;
                            comentarBtn.style.background = '#007bff';
                            comentarBtn.style.cursor = 'pointer';

                            comentarBtn.onmouseover = () => comentarBtn.style.background = '#339dff';
                            comentarBtn.onmouseout  = () => comentarBtn.style.background = '#007bff';
                        } else {
                            comentarBtn.disabled = true;
                            comentarBtn.style.background = '#ccc';
                            comentarBtn.style.cursor = 'not-allowed';
                            comentarBtn.onmouseover = null;
                            comentarBtn.onmouseout  = null;
                        }
                    });

                    // Cancelar → esconder botões e limpar textarea
                    cancelarBtn.addEventListener('click', () => {
                        textarea.value = '';
                        comentarBtn.disabled = true;
                        comentarBtn.style.background = '#ccc';
                        btns.style.display = 'none';
                        textarea.blur();
                    });
                }
            </script>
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

                    {{-- Botão de Criação de Votação --}}
                    @if(Auth::id() == $event->creator_id)
                        <div class="d-grid mt-3">
                            <button class="btn btn-warning btn-lg" data-bs-toggle="modal" data-bs-target="#createPollModal">
                                Criar Votação
                            </button>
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

    @if(Auth::id() == $event->creator_id)
        <!-- Modal -->
        <div class="modal fade" id="createPollModal" tabindex="-1" aria-labelledby="createPollModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="createPollModalLabel">Criar Votação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body">

                <form id="pollForm" action="{{ route('poll.store', $event->id) }}" method="POST">
                @csrf

                <label class="form-label">Pergunta:</label>
                <input class="form-control mb-3" type="text" name="content" required>

                <label class="form-label">Opções (mínimo 2):</label>

                <div id="options-container">
                    <div class="input-group mb-2">
                    <input class="form-control" type="text" name="options[]" required>
                    <button type="button" class="btn btn-danger remove-option">X</button>
                    </div>
                    <div class="input-group mb-2">
                    <input class="form-control" type="text" name="options[]" required>
                    <button type="button" class="btn btn-danger remove-option">X</button>
                    </div>
                </div>

                <button type="button" class="btn btn-secondary mt-2" onclick="addOption()">Adicionar Opção</button>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-success">Criar Votação</button>
                </div>

                </form>

            </div>

            </div>
        </div>
        </div>

        <script>
            function addOption() {
                const container = document.getElementById('options-container');

                const div = document.createElement('div');
                div.classList.add('input-group', 'mb-2');
                div.innerHTML = `
                    <input class="form-control" type="text" name="options[]" required>
                    <button type="button" class="btn btn-danger remove-option">X</button>
                `;
                container.appendChild(div);
            }

            // Remove option dynamically
            document.addEventListener('click', function(e) {
                if(e.target.classList.contains('remove-option')) {
                    const container = document.getElementById('options-container');
                    // Only remove if more than 2 options exist
                    if(container.querySelectorAll('.input-group').length > 2){
                        e.target.parentElement.remove();
                    } else {
                        alert('A Votação precisa ter pelo menos 2 opções.');
                    }
                }
            });

            // Validate form before submit
            document.getElementById('pollForm').addEventListener('submit', function(e){
                const inputs = document.querySelectorAll('#options-container input');
                const filled = Array.from(inputs).filter(input => input.value.trim() !== '');
                if(filled.length < 2){
                    e.preventDefault();
                    alert('Por favor, insira pelo menos 2 opções não vazias.');
                }
            });
        </script>
    @endif


@endsection