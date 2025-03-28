<?php

namespace Modules\EmailTemplates\Observers;

use Modules\EmailTemplates\app\Models\HotelTransaction;

class HotelTransactionObserver
{
    /**
     * Handle the HotelTransaction "created" event.
     */
    public function created(HotelTransaction $hoteltransaction): void
    {
        //
    }

    /**
     * Handle the HotelTransaction "updated" event.
     */
    public function updated(HotelTransaction $hoteltransaction): void
    {
        //
    }

    /**
     * Handle the HotelTransaction "deleted" event.
     */
    public function deleted(HotelTransaction $hoteltransaction): void
    {
        //
    }

    /**
     * Handle the HotelTransaction "restored" event.
     */
    public function restored(HotelTransaction $hoteltransaction): void
    {
        //
    }

    /**
     * Handle the HotelTransaction "force deleted" event.
     */
    public function forceDeleted(HotelTransaction $hoteltransaction): void
    {
        //
    }
}
