<?php
namespace Modules\Preference\Livewire;
use Livewire\Component;

class Preference extends Component
{
    public $activeTab = 'language-region';
    public function render(){
        return view('preference::livewire.preference');
    }

    public function switchTab($tab){
        $this->activeTab = $tab;
    }
}
