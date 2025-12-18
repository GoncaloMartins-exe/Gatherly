<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Event;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
*/

// Canal Privado do Utilizador
// Só deixa entrar se o ID do utilizador logado for igual ao ID do canal.
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('chat.{eventId}', function ($user, $eventId) {
    $event = Event::find($eventId);
    
    if (!$event) return false;

    // Admin pode entrar sempre
    if ($user->isAdmin()) return true;

    // Dono do evento pode entrar
    if ($event->creator_id === $user->id) return true;

    return $event->attendees()
        ->where('user_id', $user->id)
        ->wherePivot('status', 'confirmed')
        ->exists();
});