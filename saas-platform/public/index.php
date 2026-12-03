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
} catch (\Exception $e) {
    $code = $e->getCode() ?: 500;
    $message = config('debug') ? $e->getMessage() : 'Internal Server Error';
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode(['error' => $message, 'status' => $code]);
}
