<?php
return [

  'return_url' => '/airwallex/checkout',
    'client_id' => env('AIRWALLEX_CLIENT_ID', ''),
    'api_key' => env('AIRWALLEX_CLIENT_SECRET', ''),
    'mode' => env('AIRWALLEX_CLIENT_MODE', 'demo'),
    'api' => env('AIRWALLEX_CLIENT_API', 'https://api-demo.airwallex.com/api/v1')

];
