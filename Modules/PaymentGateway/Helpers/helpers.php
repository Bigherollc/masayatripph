<?php

if (!function_exists('isModuleActive')) {
    function isModuleActive(string $module): bool
    {
// Example logic: check from configuration, database, or a service
        return in_array($module, config('modules.active', []));
    }
}


if (!function_exists('formatTotal')) {
    function formatTotal($totalPrice , $membershipDiscount)
    {
        if($membershipDiscount == "0") {
            return $totalPrice;
        }
        $discountValue = $totalPrice / $membershipDiscount;
        return $totalPrice - $discountValue;        
    }
}
