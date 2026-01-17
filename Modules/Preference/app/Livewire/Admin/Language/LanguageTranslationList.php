<?php

namespace Modules\Preference\Livewire\Admin\Language;

use App\Models\Transaction;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Preference\Models\Language;
use Modules\Preference\Models\Translation;

class LanguageTranslationList extends Component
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

    public $translation_id = '';
    public $from = '';
    public $to = '';
    public $translation = '';
    public $language;

    protected function rules()
    {
        return [
            'from' => ['required',Rule::unique('translations', 'from')
                ->where('locale', $this->language->locale)
                ->ignore($this->translation_id),],
            'to' => ['required'],
        ];
    }

    public $columns = [
        ['field' => 'from', 'title' => 'From'],
        ['field' => 'to', 'title' => 'To'],
        ['field' => 'locale', 'title' => 'Locale'],
    ];

    public function render()
    {
        $data = Translation::orderBy('from', 'asc')
            ->where('locale',$this->language->locale)
            ->where(function ($query) {
                $query->where('from', 'like', '%' . $this->search . '%')
                    ->orWhere('from', 'like', '%' . $this->search . '%');
            })
            ->paginate($this->perPage);
        return view('preference::livewire.admin.language.language-translation-list', ['data' => $data]);
    }

    public function activate($id)
    {
        Language::where('id', $id)->update(['is_active' => DB::raw('1 - is_active')]);

    }

    public function mount($id = null)
    {
        $this->language = Language::find($id);
        $this->reset(['from', 'to', 'translation_id', 'translation']);
    }

    public function edit($id)
    {
        $this->translation = Translation::find($id);

        if ($this->translation) {
            $this->translation_id = $this->translation->id;
            $this->from = $this->translation->from;
            $this->to = $this->translation->to;
        } else {
            session()->flash('error', 'Translation not found.');
        }
    }


    public function create()
    {
        $this->validate();

        $languageData = [
            'from' => $this->from,
            'to' => $this->to,
            'locale' => $this->language->locale,
        ];

        if ($this->translation_id) {
            $this->translation->update($languageData);
            $this->clear();
            session()->flash('success', 'Translation updated successfully.');
        } else {
            Translation::create($languageData);
            $this->clear();
            session()->flash('success', 'Translation created successfully.');
        }

        // Clear the new translation cache system
        clear_translation_cache($this->language->locale);
        
        // Also clear old cache key for backward compatibility
        $cacheKey = "translation_{$this->language->locale}_" . Str::slug($this->from,'_');
        Cache::forget($cacheKey);

        return redirect()->back();

    }

    public function clear()
    {
        $this->to = '';
        $this->from = '';
        $this->translation_id = '';
        $this->translation = null;
    }

    public function destroy($id)
    {
        $translation = Translation::find($id);
        if ($translation) {
            $locale = $translation->locale;
            $translation->delete();
            
            // Clear translation cache for this locale
            clear_translation_cache($locale);
            
            session()->flash('success', 'Data deleted successfully.');
        }
    }

    public function cancel()
    {
        $this->reset(['from', 'to','translation_id', 'translation']);
    }

}
