<?php

namespace Modules\Tours\Livewire\Admin;

use Livewire\Component;
use App\Models\TravelPackage;
use App\Models\TravelRate;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Modules\Preference\Models\Currency;
use Illuminate\Support\Facades\DB;

class ManageTour extends Component
{
    public $tourId;
    public $tour;

    public $dateRange = '';
    public $dates = [];
    public $rates = [];
    public $currencies = [];
    public $currency;
    public $availability;
    public $contractPrice;
    public $markupPercentage;
    public $sellingPrice;
    public $points;
    public $status = 1;

    public $startDate;
    public $endDate;
    public $selectedDays = [];
    public $editMode = false;
    public $dateTableStart;
    public $dateTableEnd;

    protected $rules = [
        'currency' => 'required',
        'contractPrice' => 'required|numeric|min:0',
        'markupPercentage' => 'required|numeric|min:0',
        'sellingPrice' => 'required|numeric|min:0',
        'points' => 'required|numeric|min:0',
        'availability' => 'required|numeric|min:0',
    ];

    public function mount($id)
    {
        $this->tourId = $id;
        $this->tour = TravelPackage::findOrFail($id);

        $this->startDate = now();
        $this->endDate   = now()->addDays(13);

        $this->dateRange = $this->startDate->format('d M Y') . ' - ' . $this->endDate->format('d M Y');

        $this->dateTableStart = $this->startDate;
        $this->dateTableEnd   = $this->endDate;

        $this->currencies = Currency::all();
        $this->loadRates();
    }

    public function toggleDay($day)
    {
        if (!in_array($day, ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'])) {
            return;
        }

        if (in_array($day, $this->selectedDays)) {
            $this->selectedDays = array_diff($this->selectedDays, [$day]);
        } else {
            $this->selectedDays[] = $day;
        }
    }

    // Automatically calculate sellingPrice & points when contractPrice changes
    public function updatedContractPrice()
    {
        $this->calculateSellingPrice();
    }

    // Automatically calculate sellingPrice & points when markupPercentage changes
    public function updatedMarkupPercentage()
    {
        $this->calculateSellingPrice();
    }

    // Automatically calculate points when sellingPrice changes
    public function updatedSellingPrice()
    {
        if ($this->sellingPrice !== null && $this->sellingPrice !== '') {
            $this->points = round(floatval($this->sellingPrice) / 1.2);
        }
    }

    // Automatically calculate sellingPrice when points change
    public function updatedPoints()
    {
        if ($this->points !== null && $this->points !== '') {
            $this->sellingPrice = number_format(floatval($this->points) * 1.2, 2, '.', '');
        }
    }

    // Common calculation used by other lifecycle hooks
    public function calculateSellingPrice()
    {
        if (
            $this->contractPrice !== null && $this->contractPrice !== '' &&
            $this->markupPercentage !== null && $this->markupPercentage !== ''
        ) {
            $contract = floatval($this->contractPrice);
            $markup = floatval($this->markupPercentage);

            $selling = $contract * (1 + $markup / 100);
            $this->sellingPrice = number_format($selling, 2, '.', '');
            $this->points = round($selling / 1.2);
        }
    }

    public function changeDateRange()
    {
        if (!$this->dateRange) {
            session()->flash('error', 'Please select a date range');
            return;
        }

        $newDate = explode(' - ', $this->dateRange);

        if (count($newDate) !== 2) {
            session()->flash('error', 'Invalid date range format');
            return;
        }

        try {
            $this->startDate = Carbon::createFromFormat('d M Y', trim($newDate[0]));
            $this->endDate   = Carbon::createFromFormat('d M Y', trim($newDate[1]));

            // Validate end date is after start date
            if ($this->endDate->lt($this->startDate)) {
                session()->flash('error', 'End date must be after start date');
                return;
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Invalid date format');
            return;
        }

        // Update table dates to match the selected range
        $this->dateTableStart = $this->startDate;
        $this->dateTableEnd   = $this->endDate;

        $this->loadRates();
        session()->flash('success', 'Date range updated successfully!');
    }

    public function scrollDates($direction)
    {
        $days = $this->dateTableEnd->diffInDays($this->dateTableStart);

        if ($direction === 'left') {
            // Move to earlier dates
            $this->dateTableStart = $this->dateTableStart->subDays($days + 1);
            $this->dateTableEnd   = $this->dateTableEnd->subDays($days + 1);
        } else {
            // Move to later dates
            $this->dateTableStart = $this->dateTableStart->addDays($days + 1);
            $this->dateTableEnd   = $this->dateTableEnd->addDays($days + 1);
        }

        // Load rates only for the table view range
        $this->loadRates(true);
    }

    public function loadRates($tableOnly = false)
    {
        $start = $tableOnly ? $this->dateTableStart : $this->startDate;
        $end   = $tableOnly ? $this->dateTableEnd   : $this->endDate;

        // Limit the date range to prevent memory issues
        $maxDays = 365;
        if ($start->diffInDays($end) > $maxDays) {
            $end = $start->copy()->addDays($maxDays);
            session()->flash('warning', "Date range limited to {$maxDays} days for performance.");
        }

        // Use strings instead of Carbon objects for better performance
        $period = CarbonPeriod::create($start, $end);
        $this->dates = [];
        foreach ($period as $date) {
            $this->dates[] = $date->format('Y-m-d');
        }

        // Use single query with whereBetween for better performance
        $rates = TravelRate::where('travel_package_id', $this->tourId)
            ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
            ->get()
            ->keyBy('date');

        $this->rates = [];
        foreach ($this->dates as $dateString) {
            $rate = $rates[$dateString] ?? null;

            $this->rates[] = [
                'date' => $dateString,
                'id' => $rate ? $rate->id : null,
                'currency' => $rate ? $rate->currency : null,
                'availability' => $rate ? $rate->availability : null,
                'contract_price' => $rate ? floatval($rate->contract_price) : null,
                'markup_percentage' => $rate ? floatval($rate->markup_percentage) : null,
                'selling_price' => $rate ? floatval($rate->selling_price) : null,
                'points' => $rate ? intval($rate->points) : null,
            ];
        }
    }

    public function bulkUpdate()
    {
        $this->validate();

        // Check if at least one field has value
        if (
            empty($this->currency) &&
            $this->contractPrice === null &&
            $this->markupPercentage === null &&
            $this->sellingPrice === null &&
            $this->points === null &&
            $this->availability === null
        ) {
            session()->flash('error', 'Please fill at least one field to update');
            return;
        }

        $period = CarbonPeriod::create($this->startDate, $this->endDate);
        $updatedCount = 0;

        foreach ($period as $date) {
            $dayName = $date->format('l');

            if (!empty($this->selectedDays) && !in_array($dayName, $this->selectedDays)) {
                continue;
            }

            try {
                TravelRate::updateOrCreate(
                    [
                        'travel_package_id' => $this->tourId,
                        'date' => $date->format('Y-m-d'),
                    ],
                    array_filter([
                        'currency' => $this->currency,
                        'availability' => $this->availability ? intval($this->availability) : null,
                        'contract_price' => $this->contractPrice ? floatval($this->contractPrice) : null,
                        'markup_percentage' => $this->markupPercentage ? floatval($this->markupPercentage) : null,
                        'selling_price' => $this->sellingPrice ? floatval($this->sellingPrice) : null,
                        'points' => $this->points ? intval($this->points) : null,
                    ], fn($value) => $value !== null && $value !== '')
                );
                $updatedCount++;
            } catch (\Exception $e) {
                session()->flash('error', 'Error updating rates: ' . $e->getMessage());
                return;
            }
        }

        // Clear ALL fields including selected days
        $this->reset([
            'currency',
            'contractPrice',
            'markupPercentage',
            'sellingPrice',
            'points',
            'availability',
            'selectedDays'
        ]);

        session()->flash('success', "Successfully updated {$updatedCount} dates!");
        $this->loadRates();
    }

    public function updateRate($index)
    {
        if (!isset($this->rates[$index])) {
            session()->flash('error', 'Invalid rate index');
            return;
        }

        $rate = $this->rates[$index];

        // Auto-calculate points if selling price is entered
        if ($rate['selling_price'] && empty($rate['points'])) {
            $rate['points'] = round(floatval($rate['selling_price']) / 1.2);
        }

        // Auto-calculate selling price if points is entered
        if ($rate['points'] && empty($rate['selling_price'])) {
            $rate['selling_price'] = number_format(floatval($rate['points']) * 1.2, 2, '.', '');
        }

        try {
            DB::transaction(function () use ($rate) {
                TravelRate::updateOrCreate(
                    [
                        'travel_package_id' => $this->tourId,
                        'date' => $rate['date'],
                    ],
                    array_filter([
                        'currency' => $rate['currency'],
                        'availability' => $rate['availability'] ? intval($rate['availability']) : null,
                        'contract_price' => $rate['contract_price'] ? floatval($rate['contract_price']) : null,
                        'markup_percentage' => $rate['markup_percentage'] ? floatval($rate['markup_percentage']) : null,
                        'selling_price' => $rate['selling_price'] ? floatval($rate['selling_price']) : null,
                        'points' => $rate['points'] ? intval($rate['points']) : null,
                    ])
                );
            });

            // Update the local rates array
            $this->rates[$index] = $rate;
            session()->flash('success', 'Rate updated successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update rate: ' . $e->getMessage());
        }
    }

    public function toggleEdit()
    {
        $this->editMode = !$this->editMode;
    }

    public function saveUpdates()
    {
        $updatedCount = 0;

        foreach ($this->rates as $index => $rate) {
            // Skip if no changes or empty data
            if (empty(array_filter($rate, fn($value) => $value !== null && $value !== ''))) {
                continue;
            }

            // Auto-calculations for each rate
            if (!empty($rate['selling_price']) && empty($rate['points'])) {
                $rate['points'] = round(floatval($rate['selling_price']) / 1.2);
            }
            if (!empty($rate['points']) && empty($rate['selling_price'])) {
                $rate['selling_price'] = number_format(floatval($rate['points']) * 1.2, 2, '.', '');
            }

            try {
                TravelRate::updateOrCreate(
                    [
                        'travel_package_id' => $this->tourId,
                        'date' => $rate['date'],
                    ],
                    array_filter([
                        'currency' => $rate['currency'],
                        'availability' => $rate['availability'] ? intval($rate['availability']) : null,
                        'contract_price' => $rate['contract_price'] ? floatval($rate['contract_price']) : null,
                        'markup_percentage' => $rate['markup_percentage'] ? floatval($rate['markup_percentage']) : null,
                        'selling_price' => $rate['selling_price'] ? floatval($rate['selling_price']) : null,
                        'points' => $rate['points'] ? intval($rate['points']) : null,
                    ])
                );
                $updatedCount++;
            } catch (\Exception $e) {
                session()->flash('error', 'Error saving rate for date: ' . $rate['date']);
                return;
            }
        }

        $this->editMode = false;

        if ($updatedCount > 0) {
            session()->flash('success', "Successfully updated {$updatedCount} rates!");
        } else {
            session()->flash('info', 'No changes were made.');
        }

        $this->loadRates();
    }

    public function cancelEdit()
    {
        $this->editMode = false;
        $this->loadRates();
        session()->flash('info', 'Edit cancelled. Changes were not saved.');
    }

    public function render()
    {
        return view('tours::livewire.admin.manage_tour');
    }
}
