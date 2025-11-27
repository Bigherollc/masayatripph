<?php

namespace Modules\EmailTemplates\Observers;

use Modules\EmailTemplates\app\Models\TourTransaction;

class TourTransactionObserver
{
    /**
     * Handle the TourTransaction "created" event.
     */
    public function created(TourTransaction $tourtransaction): void
    {
        //
    }

    /**
     * Handle the TourTransaction "updated" event.
     */
    public function updated(TourTransaction $tourtransaction): void
    {
        //
    }

    /**
     * Handle the TourTransaction "deleted" event.
     */
    public function deleted(TourTransaction $tourtransaction): void
    {
        //
    }

    /**
     * Handle the TourTransaction "restored" event.
     */
    public function restored(TourTransaction $tourtransaction): void
    {
        //
    }

    /**
     * Handle the TourTransaction "force deleted" event.
     */
    public function forceDeleted(TourTransaction $tourtransaction): void
    {
        //
    }
}
