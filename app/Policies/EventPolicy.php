<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventPolicy
{
    public function viewAny(User $user): bool { return false; }

    public function view(User $user, Event $event): bool
    {
        return $event->visibility === 'public' ||
            $user->id === $event->creator_id ||
            $user->isAdmin() ||
            $event->attendees->contains($user->id);
    }

    public function create(User $user): bool { 
        return !$user->isAdmin();
     }

    public function update(User $user, Event $event): bool
    {
        return $user->id === $event->creator_id; 
    }

    public function delete(User $user, Event $event): bool
    {
        return $user->id === $event->creator_id || $user->isAdmin();
    }

    public function restore(User $user, Event $event): bool { return false; }
    public function forceDelete(User $user, Event $event): bool { return false; }
    public function createPoll(User $user, Event $event): bool { return $user->id === $event->creator_id; }
    public function removeAttendee(User $user, Event $event): bool { return $user->id === $event->creator_id; }
    public function manage(User $user, Event $event): bool { return $user->id === $event->creator_id; }

    /**
     * Controla quem pode ver a página de checkout.
     */
    public function purchaseTicket(User $user, Event $event)
    {
        // 1. Procura o utilizador na lista de attendees deste evento.
        $attendance = $event->attendees()->find($user->id);

        // CENÁRIO A: O user NÃO está na lista 
        if (!$attendance) {
            return true;
        }

        // CENÁRIO B: O user JÁ está na lista.
        if ($attendance->pivot && $attendance->pivot->status === 'awaiting_payment') {
            return true;
        }

        return false;
    }

    public function cancel(User $user, Event $event): bool
    {
        return ($user->id === $event->creator_id || $user->isAdmin()) 
            && $event->status !== 'cancelled';
    }

    public function uploadFiles(User $user, Event $event): Response
    {
        if ($event->status === 'cancelled') {
            return Response::deny('Não é possível adicionar ficheiros a um evento cancelado.');
        }

        if ($event->isOwner($user)) {
            return Response::allow();
        }

        $isConfirmedAttendee = $event->attendees()
            ->where('user_id', $user->id)
            ->wherePivot('status', 'confirmed')
            ->exists();

        return $isConfirmedAttendee
            ? Response::allow()
            : Response::deny('Apenas participantes confirmados podem partilhar ficheiros.');
    }
}