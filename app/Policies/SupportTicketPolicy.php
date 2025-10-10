<?php

namespace App\Policies;

use App\Models\User;
use App\Models\SupportTicket;
use Illuminate\Auth\Access\HandlesAuthorization;

class SupportTicketPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_support::ticket');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SupportTicket $supportTicket): bool
    {
        // Allow users to view their own tickets or admin users with permission
        return $supportTicket->user_id === $user->id || $user->can('view_support::ticket');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Allow all authenticated users to create support tickets
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SupportTicket $supportTicket): bool
    {
        // Allow users to update their own tickets or admin users with permission
        return $supportTicket->user_id === $user->id || $user->can('update_support::ticket');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SupportTicket $supportTicket): bool
    {
        return $user->can('delete_support::ticket');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_support::ticket');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, SupportTicket $supportTicket): bool
    {
        return $user->can('force_delete_support::ticket');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_support::ticket');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, SupportTicket $supportTicket): bool
    {
        return $user->can('restore_support::ticket');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_support::ticket');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, SupportTicket $supportTicket): bool
    {
        return $user->can('replicate_support::ticket');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_support::ticket');
    }
}
