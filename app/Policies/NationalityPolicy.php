<?php

namespace App\Policies;

use App\Models\Nationality;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NationalityPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_admin && $user->can('view_any_nationality');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Nationality $nationality): bool
    {
        return $user->is_admin && $user->can('view_nationality');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->is_admin && $user->can('create_nationality');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Nationality $nationality): bool
    {
        return $user->is_admin && $user->can('update_nationality');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Nationality $nationality): bool
    {
        return $user->is_admin && $user->can('delete_nationality');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Nationality $nationality): bool
    {
        return $user->is_admin && $user->can('restore_nationality');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Nationality $nationality): bool
    {
        return $user->is_admin && $user->can('force_delete_nationality');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Nationality $nationality): bool
    {
        return $user->is_admin && $user->can('replicate_nationality');
    }

    /**
     * Determine whether the user can reorder the model.
     */
    public function reorder(User $user): bool
    {
        return $user->is_admin && $user->can('reorder_nationality');
    }
}
