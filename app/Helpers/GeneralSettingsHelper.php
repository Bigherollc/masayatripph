<?php

if (!function_exists('getGeneralSetting')) {
    function getGeneralSetting($key, $default = null)
    {
        $setting = \App\Models\GeneralSetting::where('category', 'site_settings')->first();
        return $setting?->payload[$key] ?? $default;
    }
}
