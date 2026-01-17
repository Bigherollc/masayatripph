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

    /**
     * Import translations for a specific language
     */
    public function importTranslations($id)
    {
        $language = Language::find($id);
        
        if (!$language) {
            session()->flash('error', 'Language not found.');
            return;
        }

        try {
            \Artisan::call('translations:import', ['locale' => $language->locale]);
            $output = \Artisan::output();
            
            // Check if any translations were imported
            if (strpos($output, 'Imported: 0') !== false) {
                session()->flash('info', "No new translations to import for {$language->name}. All translations are up to date.");
            } else {
                session()->flash('success', "Translations imported successfully for {$language->name}!");
            }
            
            \Log::info("Manual translation import triggered for {$language->locale}");
        } catch (\Exception $e) {
            session()->flash('error', "Failed to import translations: " . $e->getMessage());
            \Log::error("Translation import error for {$language->locale}: " . $e->getMessage());
        }
    }

    /**
     * Import translations for all active languages
     */
    public function importAllTranslations()
    {
        try {
            \Artisan::call('translations:import');
            session()->flash('success', 'Translations imported successfully for all active languages!');
            \Log::info('Bulk translation import triggered for all active languages');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to import translations: ' . $e->getMessage());
            \Log::error('Bulk translation import error: ' . $e->getMessage());
        }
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
