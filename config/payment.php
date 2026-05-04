<?php
/**
 * Payment Gateway Configuration
 */

return [
    'default' => env('PAYMENT_GATEWAY', 'stripe'),
    
    'stripe' => [
        'public_key' => env('STRIPE_PUBLIC_KEY', ''),
        'secret_key' => env('STRIPE_SECRET_KEY', ''),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET', ''),
    ],
    
    'paypal' => [
        'client_id' => env('PAYPAL_CLIENT_ID', ''),
        'client_secret' => env('PAYPAL_CLIENT_SECRET', ''),
        'mode' => env('PAYPAL_MODE', 'sandbox'),
    ],
    
    'default_currency' => 'NGN',
    'currencies' => [
        'NGN' => 'Nigerian Naira (₦)',
        'USD' => 'US Dollar ($)',
        'EUR' => 'Euro (€)',
        'GBP' => 'British Pound (£)',
        'XAF' => 'Central African CFA (FCFA)',
        'XOF' => 'West African CFA (CFA)',
        'ZAR' => 'South African Rand (R)',
        'GHS' => 'Ghanaian Cedi (₵)',
        'KES' => 'Kenyan Shilling (KSh)',
        'EGP' => 'Egyptian Pound (E£)',
        'CAD' => 'Canadian Dollar ($)',
        'AUD' => 'Australian Dollar ($)',
        'JPY' => 'Japanese Yen (¥)',
        'CNY' => 'Chinese Yuan (¥)',
        'INR' => 'Indian Rupee (₹)',
        'AED' => 'UAE Dirham (د.إ)',
        'SAR' => 'Saudi Riyal (ر.س)',
    ],
    
    'webhook_url' => env('APP_URL', 'http://localhost') . '/api/v1/webhooks/payment',
];
