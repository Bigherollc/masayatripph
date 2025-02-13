<?php
namespace Modules\Preference\Livewire;
use Livewire\Component;

class Currency extends Component
{
    public function render(){
        $currencies = \Modules\Preference\Models\Currency::active()->get();
        return view('preference::livewire.currency', compact('currencies'));
    }
}
