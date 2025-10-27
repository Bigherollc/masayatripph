<?php

namespace Modules\MasayaPoints\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\MasayaPoints\Models\MasayaPointsOrder;

class OrdersList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $data = MasayaPointsOrder::with('user')->whereHas('user')->paginate(10);
        return view('masayapoints::livewire.orders.list', ['data' => $data]);
    }

    public function destroy($id)
    {
        session()->flash('success', 'Data deleted successfully.');
    }
}
