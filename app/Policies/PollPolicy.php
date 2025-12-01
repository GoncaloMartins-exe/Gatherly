<?php

namespace App\Policies;

use App\Models\Poll;
use App\Models\User;

class PollPolicy
{
    /**
     * Quem pode ver os detalhes/estatísticas da Poll?
     * Admin e Dono do Evento
     */
    public function view(User $user, Poll $poll): bool
    {
        return $user->isAdmin() || $poll->event->isOwner($user);
    }

    /**
     * Quem pode criar polls?
     */
    public function create(User $user): bool
    {
        return true; 
    }

    /**
     * Quem pode editar/fechar a poll?
     * Admin e Dono do Evento
     */
    public function update(User $user, Poll $poll): bool
    {
        return $user->isAdmin() || $poll->event->isOwner($user);
    }

    /**
     * Quem pode apagar a poll?
     * Admin e Dono do Evento
     */
    public function delete(User $user, Poll $poll): bool
    {
        return $user->isAdmin() || $poll->event->isOwner($user);
    }

    /**
     * Quem pode votar?
     * Apenas participantes confirmados
     */
    public function vote(User $user, Poll $poll): bool
    {
        return $poll->event->attendees()
                    ->where('user_id', $user->id)
                    ->wherePivot('status', 'confirmed')
                    ->exists();
    }
}