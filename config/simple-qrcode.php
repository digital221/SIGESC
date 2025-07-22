<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Simple QrCode Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for the Simple QrCode package.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Default Image Backend
    |--------------------------------------------------------------------------
    |
    | This option controls the default image backend that will be used
    | to generate QR codes. By default, the package will try to use
    | imagick if available, otherwise it will use GD.
    |
    | Supported: "imagick", "gd"
    |
    */
    'image_backend' => 'gd',

    /*
    |--------------------------------------------------------------------------
    | Default Image Format
    |--------------------------------------------------------------------------
    |
    | This option controls the default image format for QR codes.
    |
    | Supported: "png", "svg", "eps"
    |
    */
    'format' => 'png',

    /*
    |--------------------------------------------------------------------------
    | Default Size
    |--------------------------------------------------------------------------
    |
    | This option controls the default size of QR codes in pixels.
    |
    */
    'size' => 200,

    /*
    |--------------------------------------------------------------------------
    | Default Margin
    |--------------------------------------------------------------------------
    |
    | This option controls the default margin around QR codes.
    |
    */
    'margin' => 1,

    /*
    |--------------------------------------------------------------------------
    | Default Error Correction
    |--------------------------------------------------------------------------
    |
    | This option controls the default error correction level.
    |
    | Supported: "L" (7%), "M" (15%), "Q" (25%), "H" (30%)
    |
    */
    'error_correction' => 'M',
];
