<?php

namespace App\View\Components;

use Illuminate\View\Component;

class CustomAccordion extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public $booking;

    public $successBooking;

    public $cancelledBooking;

    public function __construct($booking, $successBooking, $cancelledBooking)
    {
        $this->booking = $booking;
        $this->successBooking = $successBooking;
        $this->cancelledBooking = $cancelledBooking;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.custom-accordion');
    }
}
