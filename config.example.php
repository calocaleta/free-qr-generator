<?php
/**
 * Configuration File (Example)
 * Copy this to config.php and customize as needed
 */

return [
    // Application Settings
    'app' => [
        'name' => 'Free QR Generator',
        'version' => '1.0.0',
        'debug' => false, // Set to true for development
    ],

    // QR Code Settings
    'qr' => [
        'default_size' => 300,
        'min_size' => 100,
        'max_size' => 2000,
        'default_margin' => 10,
        'default_error_level' => 'M', // L, M, Q, H
        'default_format' => 'png',
        'max_logo_size' => 5 * 1024 * 1024, // 5MB
    ],

    // Batch Generation
    'batch' => [
        'enabled' => true,
        'max_items' => 100,
        'timeout' => 300, // seconds
    ],

    // Security
    'security' => [
        'csrf_enabled' => true,
        'session_lifetime' => 7200, // 2 hours
        'rate_limit' => [
            'enabled' => false, // Set to true to enable
            'max_requests' => 100,
            'time_window' => 3600, // 1 hour
        ],
    ],

    // Storage
    'storage' => [
        'temp_dir' => sys_get_temp_dir(),
        'cleanup_age' => 3600, // Delete temp files older than 1 hour
    ],

    // Allowed file types for logos
    'allowed_logo_types' => [
        'image/png',
        'image/jpeg',
        'image/jpg',
        'image/gif',
        'image/svg+xml',
    ],

    // Features
    'features' => [
        'url' => true,
        'text' => true,
        'email' => true,
        'sms' => true,
        'phone' => true,
        'vcard' => true,
        'wifi' => true,
        'location' => true,
        'batch' => true,
        'logo' => true,
        'custom_colors' => true,
    ],
];
