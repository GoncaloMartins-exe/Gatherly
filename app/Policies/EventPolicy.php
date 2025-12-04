<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }


    public function view(User $user, Event $event): bool
    {
        return $event->is_public || 
           $user->id === $event->creator_id || 
           $user->isAdmin() ||
           $event->attendees->contains($user->id);
    }


    public function create(User $user): bool
    {
        return true; 
    }

    public function update(User $user, Event $event): bool
    {
        return $user->id === $event->creator_id || $user->roles->contains('name', 'admin');
    }

    public function delete(User $user, Event $event): bool
    {
        return $user->id === $event->creator_id || $user->roles->contains('name', 'admin');
    }

    public function restore(User $user, Event $event): bool
    {
        return false;
    }

    public function forceDelete(User $user, Event $event): bool
    {
        return false;
    }
    public function createPoll(User $user, Event $event): bool
    {
        return $user->id === $event->creator_id;
    }

    public function removeAttendee(User $user, Event $event): bool
    {
        return $user->id === $event->creator_id;
    }
    public function manage(User $user, Event $event): bool
    {
        return $user->id === $event->creator_id;
    }
}
