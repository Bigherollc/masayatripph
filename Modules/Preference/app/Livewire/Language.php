<?php
namespace Modules\Preference\Livewire;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Language  extends Component
{
    public function render(){
        $languages = \Modules\Preference\Models\Language::orderBy('name')->get();
        return view('preference::livewire.language',compact('languages'));
    }

    public function switchLanguage($language)
    {
        // Get all locales from your Language model
        $locals =collect( Language::all())->pluck('locale')->toArray();

        // Check if the selected language exists in the list of available languages
        if (in_array($language, $locals)) {
            // Store selected language in session
            Session::put('locale', $language);

            // Set the application's locale
            app()->setLocale($language);

            // Emit event to notify frontend if necessary
            $this->emit('languageChanged');

            // Redirect back to the previous page
            return redirect()->back();
        }
    }
}
