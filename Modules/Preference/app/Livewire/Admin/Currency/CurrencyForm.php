<?php

namespace Modules\Preference\Livewire\Admin\Currency;

use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\Preference\Models\Currency;

class CurrencyForm extends Component
{

    public $id;

    public $currency;

    public $name;
    public $code;
    public $symbol;
    public $status;
    public $convert_rate;

    public function rules()
    {
        return [
            'name' => 'required|max:255',
            'code' => 'required|max:255|unique:currencies,code,' . ($this->id ?? 'NULL') . ',id',
            'symbol' => 'required|max:255',
            'convert_rate' => 'required',
        ];
    }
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


        return redirect()->to('/preference/currencies');
    }

    public function cancel()
    {
        $this->reset();
    }
}
