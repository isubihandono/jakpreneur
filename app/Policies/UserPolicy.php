<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function before(User $user, $ability)
    {
        if ($user->is_admin) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the user.
     *
     * @param User $authenticatedUser
     * @param User $user
     *
     * @return mixed
     */
    public function update(User $authenticatedUser, User $user)
    {
      if ($authenticatedUser->can('Manage User')) {
        return true;
      }

      if ($authenticatedUser->can('Edit Profil Sendiri')) {
        return $authenticatedUser->id === $user->user_id;
      }

      return false;      
    }
}
