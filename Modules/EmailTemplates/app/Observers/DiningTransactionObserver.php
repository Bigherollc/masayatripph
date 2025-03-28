<?php

namespace Modules\EmailTemplates\Observers;

use Modules\EmailTemplates\app\Models\DiningTransaction;

class DiningTransactionObserver
{
    /**
     * Handle the DiningTransaction "created" event.
     */
    public function created(DiningTransaction $diningtransaction): void
    {
        //
    }

    /**
     * Handle the DiningTransaction "updated" event.
     */
    public function updated(DiningTransaction $diningtransaction): void
    {
        //
    }

    /**
     * Handle the DiningTransaction "deleted" event.
     */
    public function deleted(DiningTransaction $diningtransaction): void
    {
        //
    }

    /**
     * Handle the DiningTransaction "restored" event.
     */
    public function restored(DiningTransaction $diningtransaction): void
    {
        //
    }

    /**
     * Handle the DiningTransaction "force deleted" event.
     */
    public function forceDeleted(DiningTransaction $diningtransaction): void
    {
        //
    }
}
