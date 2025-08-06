<?php

namespace App\Observers;

use App\Models\CommissionConfig;

class CommissionConfigObserver
{
    /**
     * Handle the CommissionConfig "updated" event.
     */
    public function updated(CommissionConfig $commissionConfig): void
    {
    }

    /**
     * Handle the CommissionConfig "created" event.
     */
    public function created(CommissionConfig $commissionConfig): void
    {
        // Notification functionality removed - now handled manually via Filament actions
    }

    /**
     * Handle the CommissionConfig "deleted" event.
     */
    public function deleted(CommissionConfig $commissionConfig): void
    {
        //
    }

    /**
     * Handle the CommissionConfig "restored" event.
     */
    public function restored(CommissionConfig $commissionConfig): void
    {
        //
    }

    /**
     * Handle the CommissionConfig "force deleted" event.
     */
    public function forceDeleted(CommissionConfig $commissionConfig): void
    {
        //
    }
}
