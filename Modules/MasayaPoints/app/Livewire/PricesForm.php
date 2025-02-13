<?php

namespace Modules\MasayaPoints\Livewire;

use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\MasayaPoints\Models\MasayaPointsPrice;

class PricesForm extends Component
{
    public $id;

    #[Rule('required|integer')]
    public $from_points = 0;

    #[Rule('required|integer')]
    public $to_points = 0;

    #[Rule('required|integer')]
    public $increment_points_by = 1000;

    #[Rule('required|integer')]
    public $extra_points_granted = 0;

    public function create()
    {
        $this->validate();

        if ($this->id) {
            $price = MasayaPointsPrice::findOrFail($this->id);
            $price->update([
                'from_points' => $this->from_points,
                'to_points' => $this->to_points,
                'increment_points_by' => $this->increment_points_by,
                'extra_points_granted' => $this->extra_points_granted
            ]);
            session()->flash('success', 'Masaya Points Price updated successfully.');
        } else {
            MasayaPointsPrice::create([
                'from_points' => $this->from_points,
                'to_points' => $this->to_points,
                'increment_points_by' => $this->increment_points_by,
                'extra_points_granted' => $this->extra_points_granted
            ]);
            session()->flash('success', 'Masaya Points Pricecreated successfully.');
        }

        $this->reset();

        return redirect()->to('/admin/masaya-points/prices');
    }

    public function cancel()
    {
        $this->reset();
    }

    public function mount($id = null)
    {
        info($id);
        if ($id) {
            
            $price = MasayaPointsPrice::findOrFail($id);
            $this->from_points = $price->from_points;
            $this->to_points = $price->to_points;
            $this->increment_points_by = $price->increment_points_by;
            $this->extra_points_granted = $price->extra_points_granted;
        }
    }

    public function render()
    {
        return view('masayapoints::livewire.prices.form');
    }
}
