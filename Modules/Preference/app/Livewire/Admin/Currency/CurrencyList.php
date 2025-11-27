<?php

namespace Modules\Preference\Livewire\Admin\Currency;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Preference\Models\Currency;

class CurrencyList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public $search = '';
    public $perPage = 10;

    // When search input updates, reset to page 1
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // When perPage dropdown changes, reset to page 1
    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'code', 'title' => 'Code'],
        ['field' => 'symbol', 'title' => 'Symbol'],        
        ['field' => 'is_active', 'title' => 'Activate','type'=>'activate'],
        ['field' => 'convert_rate', 'title' => 'Convert Rate (1 USD = ?)'],
        ['field' => 'points_value', 'title' => '1 Point to Currency'],
        ['field' => 'currency_value', 'title' => 'Currency to 1 Point'],
        ['field' => 'currency_ratio', 'title' => 'Currency Ratio'],

    ];
    public function render()
    {
        $data = Currency::orderBy('name', 'asc')
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('code', 'like', '%'.$this->search.'%')
                ->orWhere('symbol', 'like', '%'.$this->search.'%');
            })
            ->paginate($this->perPage);
        return view('preference::livewire.admin.currency.currency-list',['data'=>$data]);
    }

    public function activate($id){
        Currency::where('id', $id)->update(['is_active' => DB::raw('1 - is_active')]);

    }

    public function destroy($id)
    {
        Currency::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }

    public function fetchExchangeRates()
    {
        try {
            $apiKey = config('app.currency_api_key') ?? env('CURRENCY_API_KEY');
            
            if (!$apiKey) {
                session()->flash('error', 'Currency API key not found in environment variables.');
                return;
            }

            // Get all currency codes from database
            $currencies = Currency::all();
            
            if ($currencies->isEmpty()) {
                session()->flash('warning', 'No currencies found in database.');
                return;
            }

            // Collect currency codes and create comma-separated string
            $currencyCodes = $currencies->pluck('code')
                ->map(function($code) {
                    return strtoupper($code);
                })
                ->filter(function($code) {
                    return $code !== 'USD'; // Exclude USD as it's the base currency
                })
                ->implode(',');

            // If no currencies other than USD, just update USD to 1.0
            if (empty($currencyCodes)) {
                $usdCurrency = $currencies->where('code', 'USD')->first();
                if ($usdCurrency) {
                    $usdCurrency->update(['convert_rate' => 1.0]);
                    session()->flash('success', 'USD rate updated to 1.0');
                }
                return;
            }

            $response = Http::withOptions([
                'verify' => false, // Disable SSL verification for local development
                'timeout' => 30,
            ])->get('https://api.freecurrencyapi.com/v1/latest', [
                'apikey' => $apiKey,
                'currencies' => $currencyCodes
            ]);

            if ($response->successful()) {
                $rates = $response->json('data');
                
                if (!$rates) {
                    session()->flash('error', 'No exchange rate data received from API.');
                    return;
                }

                $updatedCount = 0;

                // Update USD to 1.0 first
                $usdCurrency = $currencies->where('code', 'USD')->first();
                if ($usdCurrency) {
                    $usdCurrency->update(['convert_rate' => 1.0]);
                    $updatedCount++;
                }

                // Update other currencies
                foreach ($currencies as $currency) {
                    $currencyCode = strtoupper($currency->code);
                    
                    if ($currencyCode !== 'USD' && isset($rates[$currencyCode])) {
                        $rate = $rates[$currencyCode];
                        $currency->update(['convert_rate' => $rate]);
                        $updatedCount++;
                    }
                }

                if ($updatedCount > 0) {
                    session()->flash('success', "Successfully updated exchange rates for {$updatedCount} currencies.");
                } else {
                    session()->flash('warning', 'No currencies were updated. Please check if your currency codes match the API data.');
                }
            } else {
                session()->flash('error', 'Failed to fetch exchange rates. API Error: ' . $response->status());
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Error fetching exchange rates: ' . $e->getMessage());
        }
    }
}