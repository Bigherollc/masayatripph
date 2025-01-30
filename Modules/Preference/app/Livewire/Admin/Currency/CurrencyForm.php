<?php

namespace Modules\Preference\Livewire\Admin\Currency;

use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\Preference\Models\Currency;

class CurrencyForm extends Component
{

    public $id;

    public $currency;

    #[Rule('required|max:255')]
    public $name;

    #[Rule('required|max:255')]
    public $code;

    #[Rule('required|max:255')]
    public $symbol;

    #[Rule('required')]
    public $convert_rate;
    public function render()
    {
        return view('preference::livewire.admin.currency.currency-form');
    }

    public function mount($id = null){
        if($id !== null){
            $this->currency = Currency::findOrFail($id);

            $this->id = $this->currency->id;
            $this->name = $this->currency->name;
            $this->code = $this->currency->code;
            $this->symbol = $this->currency->symbol;
            $this->convert_rate = $this->currency->convert_rate;
        }
    }

    public function create(){
        $this->validate();

        $currencyData = [
            'name' => $this->name,
            'code' => $this->code,
            'symbol' => $this->symbol,
            'convert_rate' => $this->convert_rate
        ];

        if($this->id){
            $this->currency->update($currencyData);
            session()->flash('success', 'Currency updated successfully.');
        }else{
            Currency::create($currencyData);
            session()->flash('success', 'Currency created successfully.');
        }


        return redirect()->route('preference.currency.index');
    }

    public function cancel()
    {
        $this->reset();
    }
}
