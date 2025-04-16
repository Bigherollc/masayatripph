<?php

$settings = App\Models\GeneralSetting::where('category', 'site_settings')->first();

return [
    'name' => 'GeneralSetting',
    'settings' => [
    	'default_plan' => isset($settings['payload']['default_plan']) ? $settings['payload']['default_plan'] : ''
    ]
];
