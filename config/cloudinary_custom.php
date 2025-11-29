<?php

return [
    'cloud' => [
        'cloud_name' => env('CLOUDINARY_CLOUD_NAME', 'dshwndijw'),
        'api_key'    => env('CLOUDINARY_API_KEY', '948956285873343'),
        'api_secret' => env('CLOUDINARY_API_SECRET', 'LrXiHBvaX0n4kGB7rBU6DBuusQA'),
    ],
    'url' => [
        'secure' => true,
    ],
    'upload_folder' => env('CLOUDINARY_UPLOAD_FOLDER', 'admindigitalserenity'),
];
