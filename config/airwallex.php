<?php
return [

  'return_url' => '/airwallex/checkout',
    'client_id' => env('AIRWALLEX_CLIENT_ID', ''),
    'api_key' => env('AIRWALLEX_CLIENT_SECRET', ''),
    'mode' => env('AIRWALLEX_CLIENT_MODE', 'demo')

];
