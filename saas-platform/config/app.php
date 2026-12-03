<?php
return [
    'app_name' => 'Digital Menu SaaS',
    'app_url' => getenv('APP_URL') ?: 'http://localhost',
    'app_env' => getenv('APP_ENV') ?: 'production',
    'debug' => getenv('APP_DEBUG') === 'true',
    
    'database' => [
        'driver' => getenv('DB_DRIVER') ?: 'mysql',
        'host' => getenv('DB_HOST') ?: 'localhost',
        'port' => getenv('DB_PORT') ?: '3306',
        'database' => getenv('DB_NAME') ?: 'digital_menu',
        'username' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
    
    'session' => [
        'lifetime' => 120,
        'secure' => getenv('APP_ENV') === 'production',
        'httponly' => true,
    ],
    
    'upload' => [
        'max_size' => 5 * 1024 * 1024, // 5MB
        'allowed_types' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
        'storage_path' => BASE_PATH . '/storage/app/public',
    ],
    
    'payment' => [
        'zarinpal' => [
            'merchant_id' => getenv('ZARINPAL_MERCHANT_ID') ?: '',
            'sandbox' => getenv('ZARINPAL_SANDBOX') === 'true',
        ],
        'idpay' => [
            'api_key' => getenv('IDPAY_API_KEY') ?: '',
            'sandbox' => getenv('IDPAY_SANDBOX') === 'true',
        ],
    ],
    
    'platform' => [
        'domain' => getenv('PLATFORM_DOMAIN') ?: 'localhost',
    ],
];
