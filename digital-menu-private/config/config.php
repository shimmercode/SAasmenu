<?php
/**
 * Application Configuration
 * PHP 7.4 compatible
 */

return array(
    // Application
    'app_name' => 'منوی دیجیتال',
    'app_url' => getenv('APP_URL') ?: 'https://yourdomain.com',
    'app_env' => getenv('APP_ENV') ?: 'production',
    'app_debug' => (bool) (getenv('APP_DEBUG') ?: false),

    // Database
    'db_host' => getenv('DB_HOST') ?: 'localhost',
    'db_port' => (int) (getenv('DB_PORT') ?: 3306),
    'db_name' => getenv('DB_NAME') ?: 'digital_menu',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
    'db_charset' => 'utf8mb4',

    // Paths
    'base_path' => dirname(__DIR__),
    'storage_path' => dirname(__DIR__) . '/storage',
    'themes_path' => dirname(__DIR__) . '/themes',
    'public_path' => dirname(__DIR__, 2) . '/public_html',

    // Security
    'csrf_token_name' => '_csrf_token',
    'session_name' => 'digital_menu_session',
    'session_lifetime' => 7200, // 2 hours
    'password_min_length' => 8,
    'login_max_attempts' => 5,
    'login_lockout_minutes' => 15,

    // Upload
    'upload_max_size' => 5242880, // 5MB
    'upload_allowed_types' => array('image/jpeg', 'image/png', 'image/webp'),
    'upload_max_width' => 2400,
    'upload_max_height' => 2400,

    // QR Code
    'qr_default_size' => 300,
    'qr_default_format' => 'png',

    // Pagination
    'per_page' => 20,
);
