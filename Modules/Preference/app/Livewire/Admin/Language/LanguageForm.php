<?php

namespace Modules\Preference\Livewire\Admin\Language;

use App\Models\Country;
use Livewire\Component;
use Modules\Preference\Models\Language;

class LanguageForm extends Component
{
    public $id;

    public $language;

    public $name;
    public $locale;
    public $direction;
    public $country;

    public $text_directions = [
        ['value' => 'ltr', 'title' => 'Left to Right (LTR)'],
        ['value' => 'rtl', 'title' => 'Right to Left (RTL)'],
    ];
    public $countries = [];

    public function rules()
    {
        return [
            'name' => 'required|max:255',
            'locale' => 'required|max:255|unique:languages,locale,' . ($this->id ?? 'NULL') . ',id',
            'direction' => 'required|max:255',
            'country' => 'required|max:255',
        ];
    }

    public function render()
    {
        return view('preference::livewire.admin.language.language-form',);
    }

    public function mount($id = null)
    {
        $countries = Country::orderBy('name')->get();
        $this->countries = $countries->map(function ($item) {
            return [
                'value' => $item->id,
                'title' => $item->name,
            ];
        });

        if ($id !== null) {
            $this->language = Language::findOrFail($id);

            $this->id = $this->language->id;
            $this->name = $this->language->name;
            $this->locale = $this->language->locale;
            $this->direction = $this->language->direction;
            $this->country = $this->language->country_id;
        }
    }

    public function create()
    {
        $this->validate();

        $languageData = [
            'name' => $this->name,
            'locale' => $this->locale,
            'direction' => $this->direction,
            'country_id' => $this->country,
        ];

        if ($this->id) {
            $this->language->update($languageData);
            session()->flash('success', 'Language updated successfully.');
        } else {
            Language::create($languageData);
            session()->flash('success', 'Language created successfully.');
        }


        return redirect()->to('/preference/languages');
    }

    public function cancel()
    {
        $this->reset();
    }
}
