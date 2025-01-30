<?php

namespace Modules\Preference\Livewire\Admin\Currency;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Preference\Models\Currency;

class CurrencyList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'code', 'title' => 'Code'],
        ['field' => 'symbol', 'title' => 'Symbol'],
        ['field' => 'is_active', 'title' => 'Activate','type'=>'activate'],
        ['field' => 'convert_rate', 'title' => 'Convert Rate (1 USD = ?)'],
    ];
    public function render()
    {
        $data = Currency::orderBy('name', 'asc')
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('code', 'like', '%'.$this->search.'%')
                ->orWhere('symbol', 'like', '%'.$this->search.'%');
            })
            ->paginate(10);
        return view('preference::livewire.admin.currency.currency-list',['data'=>$data]);
    }

    public function activate($id){
        Currency::where('id', $id)->update(['is_active' => DB::raw('1 - is_active')]);

    }

    public function destroy($id)
    {
        Currency::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
