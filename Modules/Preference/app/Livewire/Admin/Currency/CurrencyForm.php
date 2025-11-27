<?php

namespace Modules\Preference\Livewire\Admin\Currency;

use Illuminate\Support\Facades\Http;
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
    public $points_value;
    public $currency_value;
    public $currency_ratio;

    public function rules()
    {
        return [
            'name' => 'required|max:255',
            'code' => 'required|max:255|unique:currencies,code,' . ($this->id ?? 'NULL') . ',id',
            'symbol' => 'required|max:255',
            'convert_rate' => 'required',
            'points_value' => 'required|numeric',
            'currency_value' => 'required|numeric',
            'currency_ratio' => 'required|numeric',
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
            $this->points_value = $this->currency->points_value;
            $this->currency_value = $this->currency->currency_value;
            $this->currency_ratio = $this->currency->currency_ratio;
        }
    }

    public function create(){
        $this->validate();

        $currencyData = [
            'name' => $this->name,
            'code' => $this->code,
            'symbol' => $this->symbol,
            'convert_rate' => $this->convert_rate,
            'points_value' => $this->points_value,
            'currency_value' => $this->currency_value,
            'currency_ratio' => $this->currency_ratio,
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

    public function fetchCurrencyRate()
    {
        if (!$this->code) {
            session()->flash('error', 'Please enter a currency code first.');
            return;
        }

        try {
            $apiKey = config('app.currency_api_key') ?? env('CURRENCY_API_KEY');
            
            if (!$apiKey) {
                session()->flash('error', 'Currency API key not found in environment variables.');
                return;
            }

            $currencyCode = strtoupper($this->code);
            
            // If it's USD, set rate to 1.0 directly
            if ($currencyCode === 'USD') {
                $this->convert_rate = 1.0;
                session()->flash('success', "Exchange rate set to 1.0 for USD (base currency).");
                return;
            }

            $response = Http::withOptions([
                'verify' => false, // Disable SSL verification for local development
                'timeout' => 30,
            ])->get('https://api.freecurrencyapi.com/v1/latest', [
                'apikey' => $apiKey,
                'currencies' => $currencyCode
            ]);

            if ($response->successful()) {
                $rates = $response->json('data');
                
                if (isset($rates[$currencyCode])) {
                    $rate = $rates[$currencyCode];
                    $this->convert_rate = $rate;
                    
                    session()->flash('success', "Exchange rate fetched successfully for {$currencyCode}: {$rate}");
                } else {
                    session()->flash('error', "Currency code '{$currencyCode}' not found in API data.");
                }
            } else {
                session()->flash('error', 'Failed to fetch exchange rate. API Error: ' . $response->status());
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error fetching exchange rate: ' . $e->getMessage());
        }
    }
}
