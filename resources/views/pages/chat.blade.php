@extends('layouts.app')

@section('title', 'Chat de Grupo - ' . $event->title)

@section('content')
    {{-- Contentor Principal --}}
    <div id="chat-app-container" class="container py-4" data-event-id="{{ $event->id }}" data-user-id="{{ Auth::id() }}"
        data-user-name="{{ Auth::user()->name }}" data-user-image="{{ Auth::user()->profile_picture }}">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">

                {{-- Cabeçalho do Chat --}}
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('events.show', $event->id) }}"
                            class="btn btn-outline-secondary rounded-circle me-3">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <div>
                            <h4 class="mb-0 fw-bold">{{ $event->title }}</h4>
                            <small class="text-muted"><i class="bi bi-people-fill me-1"></i>Chat de Grupo</small>
                        </div>
                    </div>
                </div>

                {{-- Área Principal do Chat --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="height: 75vh;">

                    {{-- Lista de Mensagens --}}
                    <div id="chat-messages" class="card-body bg-light overflow-auto p-4 d-flex flex-column"
                        style="flex: 1;">

                        @foreach($messages as $message)
                            @php
                                $isMe = $message->user_id === Auth::id();
                            @endphp

                            <div class="d-flex mb-3 {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                                {{-- Avatar --}}
                                @if(!$isMe)
                                    <a href="{{ route('users.show', $message->user->id) }}" class="text-decoration-none">
                                        <img src="{{ $message->user->getProfileImage() }}"
                                            class="rounded-circle me-2 object-fit-cover shadow-sm hover-scale" width="35"
                                            height="35" data-bs-toggle="tooltip" title="Ver perfil de {{ $message->user->name }}">
                                    </a>
                                @endif

                                {{-- Bolha de Mensagem --}}
                                <div class="p-3 rounded-4 shadow-sm {{ $isMe ? 'bg-primary text-white' : 'bg-white text-dark' }}"
                                    style="max-width: 75%; min-width: 100px;">

                                    @if(!$isMe)
                                        <div class="small fw-bold mb-1 text-secondary" style="font-size: 0.75rem;">
                                            {{ $message->user->name }}
                                        </div>
                                    @endif

                                    <div class="text-break">{{ $message->content }}</div>

                                    <div class="text-end mt-1" style="font-size: 0.7rem; opacity: 0.7;">
                                        {{ $message->created_at->format('H:i') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    {{-- Área de Input --}}
                    <div class="card-footer bg-white p-3 border-top">
                        <form id="chat-form" class="d-flex gap-2 align-items-center">
                            <input type="text" id="message-input"
                                class="form-control rounded-pill bg-light border-0 py-2 px-4"
                                placeholder="Escreve uma mensagem..." autocomplete="off">

                            <button type="submit"
                                class="btn btn-primary rounded-circle p-2 d-flex align-items-center justify-content-center shadow-sm hover-scale"
                                style="width: 45px; height: 45px; transition: transform 0.2s;">
                                <i class="bi bi-send-fill"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/chat.js') }}"></script>
@endpush