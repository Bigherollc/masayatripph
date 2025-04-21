<?php

if (!function_exists('getGeneralSetting')) {
    function getGeneralSetting($key, $default = null)
    {
        $setting = \App\Models\GeneralSetting::where('category', 'site_settings')->first();
        return $setting?->payload[$key] ?? $default;
    }
}
if (!function_exists('getMembershipDiscount')) {
    function getMembershipDiscount($key, $default = null)
    {
        $setting = \App\Models\GeneralSetting::where('category', 'membership_settings')->first();
        return $setting?->payload[$key] ?? $default;
    }
}
if (!function_exists('currencyToMasayaPoint')) {
    function currencyToMasayaPoint($amount = 0)
    {
        $setting = \Modules\MasayaPoints\Models\MasayaPointsSetting::first();
       if($setting){
            return $amount * $setting->purchase_ratio;
       }
       return 0;
    }
}
