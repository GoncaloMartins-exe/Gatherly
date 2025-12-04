<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProfilePolicy
{
    use HandlesAuthorization;

    public function before(User $user, $ability)
    {
        if ($user->isAdmin()) {
            return true;
        }
    }

    public function view(?User $authenticatedUser, User $profileUser): bool
    {
        return true; 
    }

    public function update(User $authenticatedUser, User $profileUser): bool
    {
        return $authenticatedUser->id === $profileUser->id;
    }

    /**
     * Determina se o utilizador pode eliminar a conta.
     */
    public function delete(User $authenticatedUser, User $profileUser): bool
    {
        return $authenticatedUser->id === $profileUser->id;
    }
}