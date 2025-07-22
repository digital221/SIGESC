<?php

return [
    /*
    |--------------------------------------------------------------------------
    | QR Code Backend
    |--------------------------------------------------------------------------
    |
    | This option controls the backend used for QR code generation.
    | Available backends: 'gd', 'imagick'
    |
    */
    'backend' => 'gd',

    /*
    |--------------------------------------------------------------------------
    | Default QR Code Settings
    |--------------------------------------------------------------------------
    |
    | These are the default settings for QR code generation.
    |
    */
    'defaults' => [
        'size' => 200,
        'margin' => 1,
        'format' => 'png',
        'errorCorrection' => 'M',
        'backgroundColor' => [255, 255, 255],
        'color' => [0, 0, 0],
    ],
];
