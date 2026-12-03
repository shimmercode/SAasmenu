<?php
/**
 * Digital Menu SaaS - Bootstrap
 * ================================================
 * This is the entry point for all requests.
 * All HTTP requests are routed through this file via .htaccess
 */

define('APP_START', microtime(true));
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('PUBLIC_PATH', BASE_PATH . '/public');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/error.log');

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = APP_PATH . '/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load .env file from private BASE_PATH (for cPanel / shared hosts without SetEnv)
$envFile = BASE_PATH . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    $lines = @file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (is_array($lines)) {
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }
            $key = trim(substr($trimmed, 0, $eqPos));
            $val = trim(substr($trimmed, $eqPos + 1));
            if ($key === '' || !preg_match('/^[A-Z0-9_]+$/i', $key)) {
                continue;
            }
            if ((str_starts_with($val, '"') && str_ends_with($val, '"')) || (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
                $val = substr($val, 1, -1);
            }
            if (getenv($key) === false) {
                putenv("{$key}={$val}");
                $_ENV[$key] = $val;
            }
        }
    }
}

// Load configuration
$config = require CONFIG_PATH . '/app.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load helper functions
require APP_PATH . '/Support/helpers.php';

// Application container
class App {
    private static $instance = null;
    private $bindings = [];
    private $instances = [];
    
    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function bind(string $key, $concrete): void {
        $this->bindings[$key] = $concrete;
    }
    
    public function singleton(string $key, $concrete): void {
        $this->bind($key, $concrete);
    }
    
    public function make(string $key) {
        if (isset($this->instances[$key])) {
            return $this->instances[$key];
        }
        
        if (isset($this->bindings[$key])) {
            $concrete = $this->bindings[$key];
            if (is_callable($concrete)) {
                $resolved = $concrete($this);
            } else {
                $resolved = new $concrete();
            }
            $this->instances[$key] = $resolved;
            return $resolved;
        }
        
        throw new \Exception("Binding not found: {$key}");
    }
    
    public function instance(string $key, $instance): void {
        $this->instances[$key] = $instance;
    }
}

// Bootstrap the application
if (!class_exists('App\\App')) {
    class_alias('App', 'App\\App');
}
$app = App::getInstance();
$app->instance('config', $config);

// Initialize database
$app->singleton('db', function() use ($config) {
    return new App\Core\Database($config['database']);
});

// Initialize request
$app->instance('request', new App\Core\Http\Request());

// Initialize router
$app->singleton('router', function() {
    return new App\Core\Http\Router();
});

return $app;
