<?php

namespace Modules\Room\Livewire;

use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Livewire\Component;
use Modules\Preference\Models\Currency;

class RoomRate extends Component
{
    public $hotel = [];
    public $dateRange = [];
    public $dates = [];
    public $editable = false;

    public $selectedRoomType;
    public $currency;
    public $contractPrice = '';
    public $markupPercentage = '';
    public $sellingPrice = '';
    public $masayaPoints = '';

    protected $listeners = ['changeDateRange'];

    public $roomTypes = [];
    public $roomTypeOption = [];
    public $currencies = [];

    public $startDate;
    public $endDate;

    protected $rules = [
        'selectedRoomType' => 'required',
        'currency' => 'required',
        'contractPrice' => 'required|numeric|min:0',
        'markupPercentage' => 'required|numeric|min:0',
        'sellingPrice' => 'required|numeric|min:0',
        'masayaPoints' => 'required|numeric|min:0',
    ];


    public function mount($hotelId)
    {
        $this->hotel = Hotel::select(['id', 'hotelName','minimumRate'])->findOrFail($hotelId);
        $this->init();
    }

    private function init()
    {

        $this->startDate = now();
        $this->endDate = now()->addDays(13);

        $this->dateRange = [$this->startDate->format('m/d/y'), $this->endDate->format('m/d/y')];
        $this->dates = collect(CarbonPeriod::create($this->startDate, $this->endDate))->toArray();

        $this->getCurrencies();
        $this->loadRoomTypeOptions();
        $this->getRoomTypePrice();
    }

    public function changeDateRange($date)
    {
        $newDate = explode(' - ', $date);

        $this->startDate = Carbon::parse($newDate[0]);
        $this->endDate = Carbon::parse($newDate[1]);

        // Update date range and generate new date period
        $this->dateRange = [$this->startDate->format('m/d/y'), $this->endDate->format('m/d/y')];
        $this->dates = collect(CarbonPeriod::create($this->startDate, $this->endDate))->toArray();


//        // Reload room data
        $this->getRoomTypePrice();
//
//        // Dispatch event to trigger frontend reactivity
//        $this->dispatch('reload-room-rates');
    }

    public function loadRoomTypeOptions()
    {
        $this->roomTypeOption = RoomType::where('hotelId', $this->hotel['id'])
            ->get()
            ->map(fn($roomType) => [
                'value' => $roomType->id,
                'title' => $roomType->type . ' - ' . $roomType->bedConfiguration
            ])->toArray();
    }

    private function getCurrencies()
    {
        $this->currencies = Currency::where('is_active', 1)->orderBy('code')
            ->get()
            ->map(fn($currency) => ['value' => $currency['code'], 'title' => $currency['code']])
            ->toArray();
    }

    public function updated($propertyName)
    {
        $this->getRoomTypePrice();
    }

    public function saveRoomRate()
    {
        $this->validate();

        $roomType = Room::where('id',$this->selectedRoomType)
        ->whereBetween('date', [$this->startDate, $this->endDate])
        ->update([
            'contractPrice' => $this->contractPrice,
            'markupPercentage' => $this->markupPercentage,
            'sellingPrice' => $this->sellingPrice,
            'masayaPoints' => $this->masayaPoints,
            'currency' => $this->currency,
        ]);


        session()->flash('message', 'Room rate updated successfully.');
        $this->getRoomTypePrice();
    }

    public function getRoomTypePrice(): void
    {
        $roomTypes = RoomType::where('hotelId', $this->hotel['id'])->get();

        $this->roomTypes = $roomTypes->map(function ($roomType) {
            $roomDates = [];

            foreach ($this->dates as $date) {
                $room = Room::where('hotelId', $this->hotel['id'])
                    ->where('roomTypeId', $roomType->id)
                    ->whereDate('date', Carbon::parse($date))
                    ->orderBy('date', 'desc')
                    ->select(['id', 'sellingPrice'])
                    ->first();

                $roomDates[] = $room ?? ['id' => null, 'sellingPrice' => 0];
            }

            $roomType['dates'] = $roomDates;
            return $roomType;
        });
    }


    public function render()
    {
        return view('room::livewire.room-rate');
    }
}
