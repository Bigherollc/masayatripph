<?php
use Illuminate\Support\Facades\Schema;

$settings = [];

if (Schema::hasTable('general_settings')) {
    $settings = App\Models\GeneralSetting::where('category', 'membership_settings')->first();
}

$membershipSettings = [];

if ($settings && is_array($settings->payload)) {
    foreach ($settings->payload as $key => $value) {
        $index = explode('_', $key, 2);
        if (array_key_exists($index[0], $membershipSettings)) {
            $membershipSettings[$index[0]] = array_merge(
                $membershipSettings[$index[0]], 
                [$index[1] => $value]
            );
        } else {
            $membershipSettings[$index[0]] = [$index[1] => $value];
        }
    }
}

return [
    'name' => 'Membership',
    'settings' => $membershipSettings
];
