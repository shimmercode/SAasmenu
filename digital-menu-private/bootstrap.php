<?php
/**
 * Application Bootstrap
 * PHP 7.4 compatible
 */

// Prevent re-execution
if (defined('__BOOTSTRAP_LOADED__')) {
    return array(
        'config' => $GLOBALS['__bootstrap_config'],
        'db' => $GLOBALS['__bootstrap_db'],
    );
}
define('__BOOTSTRAP_LOADED__', true);

// Error reporting
$config = require __DIR__ . '/config/config.php';
$GLOBALS['__bootstrap_config'] = $config;

if ($config['app_debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Autoloader — maps class names to directory tree search
// All classes use the global namespace; files are organized by directory.
spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/app/';

    // For namespaced references like Core\Database\Database,
    // strip the namespace and use just the leaf class name.
    $leafClass = $class;
    if (strpos($class, '\\') !== false) {
        $parts = explode('\\', $class);
        $leafClass = end($parts);
    }

    // Search all subdirectories for the class file
    $dirs = array('Core/Database', 'Core/Http', 'Core/Security', 'Core/Auth',
                  'Core/Themes', 'Controllers', 'Services', 'Repositories',
                  'Helpers', 'Models', 'Middleware');

    foreach ($dirs as $dir) {
        $file = $baseDir . $dir . '/' . $leafClass . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load helpers
require __DIR__ . '/app/Helpers/helpers.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name($config['session_name']);

    // Session security settings
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params(array(
        'lifetime' => $config['session_lifetime'],
        'path' => '/',
        'domain' => '',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax',
    ));

    session_start();
}

// Database connection
$dbConfig = array(
    'db_host' => $config['db_host'],
    'db_port' => $config['db_port'],
    'db_name' => $config['db_name'],
    'db_user' => $config['db_user'],
    'db_pass' => $config['db_pass'],
    'db_charset' => $config['db_charset'],
);

try {
    $db = Database::getInstance($dbConfig);
    $GLOBALS['__bootstrap_db'] = $db;
} catch (PDOException $e) {
    if ($config['app_debug']) {
        throw $e;
    }
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    echo 'Database connection error.';
    exit;
}

return array(
    'config' => $config,
    'db' => $db,
);
