<?php

namespace App\Observers;

use App\Models\FeeDeductionConfig;

class FeeDeductionConfigObserver
{
    /**
     * Handle the FeeDeductionConfig "updated" event.
     */
    public function updated(FeeDeductionConfig $feeDeductionConfig): void
    {
        // Notification functionality removed - now handled manually via Filament actions
    }

    /**
     * Handle the FeeDeductionConfig "created" event.
     */
    public function created(FeeDeductionConfig $feeDeductionConfig): void
    {
    }

    /**
     * Handle the FeeDeductionConfig "deleted" event.
     */
    public function deleted(FeeDeductionConfig $feeDeductionConfig): void
    {
        //
    }

    /**
     * Handle the FeeDeductionConfig "restored" event.
     */
    public function restored(FeeDeductionConfig $feeDeductionConfig): void
    {
        //
    }

    /**
     * Handle the FeeDeductionConfig "force deleted" event.
     */
    public function forceDeleted(FeeDeductionConfig $feeDeductionConfig): void
    {
        //
    }
}
