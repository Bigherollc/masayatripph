<?php

namespace Modules\MasayaPoints\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;

class TransactionsList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'perPage' => ['except' => 10],
    ];

    public $perPage = 10;

    // When perPage dropdown changes, reset to page 1
    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $data = MasayaPointsTransaction::with('user')->whereHas('user')->orderBy('created_at', 'asc')->paginate($this->perPage);

        return view('masayapoints::livewire.transactions.list', ['data' => $data]);
    }

    public function destroy($id)
    {
        session()->flash('success', 'Data deleted successfully.');
    }
}
