<?php

namespace Modules\MasayaPoints\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;

class TransactionsList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $data = MasayaPointsTransaction::with('user')->whereHas('user')->orderBy('created_at', 'asc')->paginate(10);

        return view('masayapoints::livewire.transactions.list', ['data' => $data]);
    }

    public function destroy($id)
    {
        session()->flash('success', 'Data deleted successfully.');
    }
}
