<?php

namespace Modules\Preference\Livewire\Admin\Language;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Preference\Models\Language;
use Modules\Preference\Models\Translation;

class LanguageTranslationList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $columns = [
        ['field' => 'from', 'title' => 'From'],
        ['field' => 'to', 'title' => 'To'],
        ['field' => 'locale', 'title' => 'Locale'],
    ];

    public function render()
    {
        $data = Translation::orderBy('from', 'asc')
            ->paginate(10);
        return view('preference::livewire.admin.language.language-translation-list',['data'=>$data]);
    }

    public function activate($id){
        Language::where('id', $id)->update(['is_active' => DB::raw('1 - is_active')]);

    }

    public function destroy($id)
    {
        Language::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
