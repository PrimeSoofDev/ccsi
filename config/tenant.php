<?php
/**
 * Multi-Tenancy Configuration
 * 
 * Determines how tenants are identified and data is separated
 */

return [
    'enabled' => env('MULTI_TENANT_ENABLED', true),
    
    // How to identify tenant: 'subdomain', 'domain', 'path'
    'identification' => env('TENANT_IDENTIFICATION', 'subdomain'),
    
    // Shared database with tenant_id column
    'strategy' => env('TENANT_STRATEGY', 'shared-database'),
    
    // Examples:
    // subdomain: ngo1.ccsi.com, ngo2.ccsi.com
    // domain: custom1.com, custom2.com
    // path: ccsi.com/ngo1, ccsi.com/ngo2
    
    'root_domain' => env('ROOT_DOMAIN', 'ccsi.com'),
    
    'subdomain_whitelist' => [
        'www',
        'api',
        'admin',
        'staging',
    ],
    
    'default_tenant_id' => 1,
];
