<?php

namespace Modules\Preference\Livewire\Admin\Language;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Preference\Models\Language;
use Modules\Preference\Models\Translation;

class LanguageTranslationList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $search;
    public $translation_id = '';
    public $from = '';
    public $to = '';
    public $translation = '';
    public $language;

    protected function rules()
    {
        return [
            'from' => 'required',
            'to' => 'required',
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
            ->paginate(10);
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
            $this->from = $this->translation->from; // Debug this value
            $this->to = $this->translation->to;     // Debug this value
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
        Translation::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }

    public function cancel()
    {
        $this->reset(['from', 'to','translation_id', 'translation']);
    }

}
