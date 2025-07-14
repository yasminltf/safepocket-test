<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SupportTicketPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Allow admin users to view all tickets
        return $user->canAccessPanel(filament()->getPanel('admin'));
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SupportTicket $supportTicket): bool
    {
        // Allow admin users to view any ticket, or users to view their own tickets
        return $user->canAccessPanel(filament()->getPanel('admin')) || $user->id === $supportTicket->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Allow admin users to create tickets
        return $user->canAccessPanel(filament()->getPanel('admin'));
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SupportTicket $supportTicket): bool
    {
        // Allow admin users to update any ticket, or users to update their own tickets
        return $user->canAccessPanel(filament()->getPanel('admin')) || $user->id === $supportTicket->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SupportTicket $supportTicket): bool
    {
        // Allow admin users to delete tickets
        return $user->canAccessPanel(filament()->getPanel('admin'));
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SupportTicket $supportTicket): bool
    {
        // Allow admin users to restore tickets
        return $user->canAccessPanel(filament()->getPanel('admin'));
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SupportTicket $supportTicket): bool
    {
        // Allow admin users to permanently delete tickets
        return $user->canAccessPanel(filament()->getPanel('admin'));
    }
}
