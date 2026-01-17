<?php

namespace Modules\Preference\Livewire\Admin\Language;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Preference\Models\Language;

class LanguageList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public $search = '';
    public $perPage = 10;

    // When search input updates, reset to page 1
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // When perPage dropdown changes, reset to page 1
    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'locale', 'title' => 'Code'],
        ['field' => 'direction', 'title' => 'RTL/LTR', 'type' => 'chips'],
        ['field' => 'country', 'title' => 'Country'],
        ['field' => 'is_active', 'title' => 'Activate', 'type' => 'activate'],
    ];

    public function render()
    {
        $data = Language::orderBy('name', 'asc')
            ->join('countries', 'countries.id', '=', 'languages.country_id')
            ->where(function ($query) {
                $query->where('languages.name', 'like', '%' . $this->search . '%')
                    ->orWhere('countries.name', 'like', '%' . $this->search . '%')
                    ->orWhere('languages.locale', 'like', '%' . $this->search . '%')
                    ->orWhere('languages.direction', 'like', '%' . $this->search . '%');
            })
            ->select('languages.*', 'countries.name as country')
            ->paginate($this->perPage);
        return view('preference::livewire.admin.language.language-list', ['data' => $data]);
    }

    public function activate($id)
    {
        Language::where('id', $id)->update(['is_active' => DB::raw('1 - is_active')]);
    }

    public function destroy($id)
    {
        Language::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
    // }
    //                     ->orWhere('languages.direction', 'like', '%'.$this->search.'%');
    //             })
    //             ->select('languages.*', 'countries.name as country')
    //             ->paginate($this->perPage);
    //         return view('preference::livewire.admin.language.language-list',['data'=>$data]);
    //     }

    // public function activate($id)
    // {
    //     Language::where('id', $id)->update(['is_active' => DB::raw('1 - is_active')]);
    // }

    // public function destroy($id)
    // {
    //     Language::find($id)->delete();
    //     session()->flash('success', 'Data deleted successfully.');
    // }
}
