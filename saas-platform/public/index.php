<?php
/**
 * Digital Menu SaaS - Public Entry Point
 * All HTTP requests are routed through this file
 */

// Bootstrap the application
require __DIR__ . '/../bootstrap/app.php';

// Load routes
$router = require __DIR__ . '/../routes/api.php';

// Get request
$request = app('request');

// Dispatch
try {
    $response = $router->dispatch($request);
    $response->send();
} catch (\Throwable $e) {
    $rawCode = (int)$e->getCode();
    $code = ($rawCode >= 400 && $rawCode <= 599) ? $rawCode : 500;
    error_log(sprintf(
        '[HTTP %d] %s in %s:%d',
        $code,
        $e->getMessage(),
        $e->getFile(),
        $e->getLine()
    ));
    $message = config('debug') ? $e->getMessage() : 'Internal Server Error';
    if (!headers_sent()) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
    }
    echo json_encode([
        'success' => false,
        'error' => $message,
        'status' => $code,
    ], JSON_UNESCAPED_UNICODE);
}
