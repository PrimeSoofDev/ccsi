<?php
/**
 * Application Configuration
 */

return [
    'name' => 'CCSI - Crystal Care Support Initiative',
    'env' => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost/ccsi'),
    'timezone' => 'UTC',
    
    'key' => env('APP_KEY', ''),
    'cipher' => 'AES-256-CBC',
];
