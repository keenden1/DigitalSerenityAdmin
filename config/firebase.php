<?php

return [
    'credentials' => [
        'file' => base_path(env('FIREBASE_CREDENTIALS')), 
    ],
    'database_url' => env('FIREBASE_DATABASE_URL'),
    'api_key' => env('FIREBASE_API_KEY'), 
];
