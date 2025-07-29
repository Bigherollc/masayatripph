<?php

namespace Modules\Preference\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Modules\Preference\Models\Currency;

class UpdateCurrencyRates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'currency:update-rates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update currency exchange rates from Free Currency API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fetching currency exchange rates...');

        try {
            $apiKey = config('app.currency_api_key') ?? env('CURRENCY_API_KEY');
            
            if (!$apiKey) {
                $this->error('Currency API key not found in environment variables.');
                return 1;
            }

            // Get all currencies from database
            $currencies = Currency::all();
            
            if ($currencies->isEmpty()) {
                $this->error('No currencies found in database.');
                return 1;
            }

            $this->info("Found " . $currencies->count() . " currencies in database.");

            // Collect currency codes (excluding USD as it's the base)
            $currencyCodes = $currencies->pluck('code')
                ->map(function($code) {
                    return strtoupper($code);
                })
                ->filter(function($code) {
                    return $code !== 'USD';
                })
                ->implode(',');

            $updatedCount = 0;

            // Update USD to 1.0 first
            $usdCurrency = $currencies->where('code', 'USD')->first();
            if ($usdCurrency) {
                $oldRate = $usdCurrency->convert_rate;
                $usdCurrency->update(['convert_rate' => 1.0]);
                $this->line("Updated USD: {$oldRate} -> 1.0 (base currency)");
                $updatedCount++;
            }

            // If no other currencies, we're done
            if (empty($currencyCodes)) {
                $this->info("✅ Only USD found. Set to 1.0 as base currency.");
                return 0;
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
                    $this->error('No exchange rate data received from API.');
                    return 1;
                }

                foreach ($currencies as $currency) {
                    $currencyCode = strtoupper($currency->code);
                    
                    if ($currencyCode !== 'USD' && isset($rates[$currencyCode])) {
                        $rate = $rates[$currencyCode];
                        $oldRate = $currency->convert_rate;
                        $currency->update(['convert_rate' => $rate]);
                        
                        $this->line("Updated {$currencyCode}: {$oldRate} -> {$rate}");
                        $updatedCount++;
                    } elseif ($currencyCode !== 'USD') {
                        $this->warn("Currency code '{$currencyCode}' not found in API data.");
                    }
                }

                if ($updatedCount > 0) {
                    $this->info("✅ Successfully updated exchange rates for {$updatedCount} currencies.");
                } else {
                    $this->warn('⚠️  No currencies were updated. Please check if your currency codes match the API data.');
                }

                return 0;
            } else {
                $this->error('Failed to fetch exchange rates. API Error: ' . $response->status());
                return 1;
            }
        } catch (\Exception $e) {
            $this->error('Error fetching exchange rates: ' . $e->getMessage());
            return 1;
        }
    }
}
