<?php
namespace Modules\Preference\Livewire;
use Illuminate\Support\Facades\App;
use Livewire\Component;

class Language  extends Component
{
    public function render(){
        $languages = \Modules\Preference\Models\Language::all();
        return view('preference::livewire.language',compact('languages'));
    }

    public function switchLanguage($language){
       $locals = collect(\Modules\Preference\Models\Language::all()->pluck('locale'));
       if(in_array($language,$locals->toArray())){
           App::setLocale($language);
           session()->put('language',$language);
       }
    }
}
