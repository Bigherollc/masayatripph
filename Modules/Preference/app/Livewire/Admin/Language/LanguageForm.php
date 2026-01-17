<?php

namespace Modules\Preference\Livewire\Admin\Language;

use App\Models\Country;
use Livewire\Component;
use Modules\Preference\Models\Language;
use App\Services\AutoTranslateLanguageService;
use Illuminate\Support\Facades\Log;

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
            'is_active' => true, // New languages are active by default
        ];

        if ($this->id) {
            $this->language->update($languageData);
            session()->flash('success', 'Language updated successfully.');
        } else {
            $language = Language::create($languageData);
            
            // Trigger auto-translation in background
            $this->triggerAutoTranslation($language->locale);
            
            session()->flash('success', 'Language created successfully! Auto-translation is in progress. Translations will be available shortly.');
        }

        return redirect()->to('/preference/languages');
    }

    /**
     * Trigger automatic translation for newly created language
     */
    protected function triggerAutoTranslation(string $locale)
    {
        try {
            // Run translation in background using dispatch
            \Illuminate\Support\Facades\Artisan::call('translations:auto-translate', [
                'locale' => $locale
            ]);
            
            Log::info("Auto-translation triggered for locale: {$locale}");
        } catch (\Exception $e) {
            Log::error("Failed to trigger auto-translation for locale: {$locale}", [
                'error' => $e->getMessage()
            ]);
        }
    }

    public function cancel()
    {
        $this->reset();
    }
}
