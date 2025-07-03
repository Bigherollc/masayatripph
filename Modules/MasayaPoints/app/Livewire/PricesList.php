<?php

namespace Modules\MasayaPoints\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\MasayaPoints\Models\MasayaPointsPrice;

class PricesList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'from_points', 'title' => 'From'],
        ['field' => 'to_points', 'title' => 'To'],
        ['field' => 'increment_points_by', 'title' => 'Increment Points By'],
        ['field' => 'extra_points_granted', 'title' => 'Extra Points Granted (%)'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '20%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '20%'],
    ];

    public function render()
    {
        $data = MasayaPointsPrice::paginate(10);

        return view('masayapoints::livewire.prices.list', ['data' => $data]);
    }

    public function destroy($id)
    {
        MasayaPointsPrice::findOrFail($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
