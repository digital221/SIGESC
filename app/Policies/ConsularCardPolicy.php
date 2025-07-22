<?php

namespace App\Policies;

use App\Models\ConsularCard;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ConsularCardPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ConsularCard $consularCard): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ConsularCard $consularCard): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ConsularCard $consularCard): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ConsularCard $consularCard): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ConsularCard $consularCard): bool
    {
        return false;
    }

    /**
     * Détermine si l'utilisateur peut approuver une carte consulaire.
     */
    public function approve(User $user, ConsularCard $consularCard): bool
    {
        return $user->can('approve_cards');
    }
}
