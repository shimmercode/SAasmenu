<?php

if (!function_exists('app')) {
    function app(string $key = null) {
        $instance = App\App::getInstance();
        if ($key === null) return $instance;
        return $instance->make($key);
    }
}

if (!function_exists('config')) {
    function config(string $key, $default = null) {
        $config = app('config');
        $keys = explode('.', $key);
        $value = $config;
        
        foreach ($keys as $k) {
            if (!isset($value[$k])) return $default;
            $value = $value[$k];
        }
        
        return $value;
    }
}

if (!function_exists('response')) {
    function response($content = '', int $status = 200, array $headers = []) {
        return new \App\Core\Http\Response($content, $status, $headers);
    }
}

if (!function_exists('abort')) {
    function abort(int $code, string $message = '') {
        http_response_code($code);
        echo json_encode(['error' => $message, 'status' => $code]);
        exit;
    }
}

if (!function_exists('now')) {
    function now(): string {
        return date('Y-m-d H:i:s');
    }
}

if (!function_exists('tenant')) {
    function tenant() {
        return $GLOBALS['current_tenant'] ?? null;
    }
}

if (!function_exists('current_user')) {
    function current_user() {
        return \App\Core\Auth\AuthService::user();
    }
}

if (!function_exists('is_tenant')) {
    function is_tenant(): bool {
        return tenant() !== null;
    }
}

if (!function_exists('sanitize')) {
    function sanitize(string $value): string {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }
}
