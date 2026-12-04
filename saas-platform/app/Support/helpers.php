<?php
/**
 * Helper Functions
 */

if (!function_exists('app')) {
    function app(?string $key = null) {
        $instance = App::getInstance();
        return $key ? $instance->make($key) : $instance;
    }
}

if (!function_exists('config')) {
    function config(string $key, $default = null) {
        $config = app('config');
        $keys = explode('.', $key);
        foreach ($keys as $k) {
            if (!is_array($config) || !array_key_exists($k, $config)) {
                return $default;
            }
            $config = $config[$k];
        }
        return $config;
    }
}

if (!function_exists('env')) {
    function env(string $key, $default = null) {
        $val = getenv($key);
        if ($val === false) {
            return $_ENV[$key] ?? $default;
        }
        return $val;
    }
}

if (!function_exists('response')) {
    function response($content = '', int $status = 200, array $headers = []) {
        return new \App\Core\Http\Response($content, $status, $headers);
    }
}

if (!function_exists('json')) {
    function json($data, int $status = 200) {
        return \App\Core\Http\Response::json($data, $status);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url) {
        return \App\Core\Http\Response::redirect($url);
    }
}

if (!function_exists('request')) {
    function request() {
        return app('request');
    }
}

if (!function_exists('session')) {
    function session(?string $key = null, $default = null) {
        if ($key === null) {
            return $_SESSION ?? [];
        }
        return $_SESSION[$key] ?? $default;
    }
}

if (!function_exists('auth')) {
    function auth() {
        return \App\Core\Auth\AuthService::user();
    }
}

if (!function_exists('is_https')) {
    function is_https(): bool {
        return (
            (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
            || strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
            || (int)($_SERVER['SERVER_PORT'] ?? 0) === 443
        );
    }
}

if (!function_exists('platform_domain')) {
    function platform_domain(): string {
        $domain = (string)config('platform.domain', 'localhost');
        $domain = strtolower(trim($domain));
        $domain = preg_replace('/:\d+$/', '', $domain);
        return $domain ?: 'localhost';
    }
}

if (!function_exists('tenant_menu_url')) {
    function tenant_menu_url(\App\Models\Tenant $tenant): string {
        if (!empty($tenant->custom_domain)) {
            return 'https://' . $tenant->custom_domain;
        }
        $domain = platform_domain();
        if ($domain === 'localhost' || filter_var($domain, FILTER_VALIDATE_IP)) {
            $base = rtrim((string)config('app_url', 'http://localhost'), '/');
            return $base . '/menu';
        }
        return 'https://' . $tenant->subdomain . '.' . $domain;
    }
}

if (!function_exists('dd')) {
    function dd(...$vars) {
        if (!config('debug')) {
            return;
        }
        echo '<pre>';
        foreach ($vars as $var) {
            var_dump($var);
        }
        echo '</pre>';
        exit;
    }
}

if (!function_exists('e')) {
    function e($string): string {
        return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        if (session_status() === PHP_SESSION_ACTIVE && empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'] ?? '';
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token(?string $token): bool {
        $expected = $_SESSION['csrf_token'] ?? '';
        if ($expected === '' || !is_string($token) || $token === '') {
            return false;
        }
        return hash_equals($expected, $token);
    }
}

if (!function_exists('render_vite_html')) {
    function render_vite_html(string $viewFile, string $entryKey): string {
        $html = is_file($viewFile) ? (string)file_get_contents($viewFile) : '';
        if ($html === '') {
            return '';
        }
        $manifestPath = PUBLIC_PATH . '/build/.vite/manifest.json';
        if (!is_file($manifestPath)) {
            return $html;
        }
        $manifest = json_decode((string)file_get_contents($manifestPath), true);
        if (!is_array($manifest) || empty($manifest[$entryKey])) {
            return $html;
        }
        $entry = $manifest[$entryKey];
        $cssFiles = [];
        $visited = [];
        $collectCss = function (string $key) use (&$collectCss, &$cssFiles, &$visited, $manifest): void {
            if (isset($visited[$key]) || empty($manifest[$key]) || !is_array($manifest[$key])) {
                return;
            }
            $visited[$key] = true;
            $chunk = $manifest[$key];
            if (!empty($chunk['imports']) && is_array($chunk['imports'])) {
                foreach ($chunk['imports'] as $imp) {
                    $collectCss((string)$imp);
                }
            }
            if (!empty($chunk['css']) && is_array($chunk['css'])) {
                foreach ($chunk['css'] as $cssRel) {
                    $cssFiles[(string)$cssRel] = true;
                }
            }
        };
        $collectCss($entryKey);

        $cssTags = '';
        foreach (array_keys($cssFiles) as $cssRel) {
            $href = '/build/' . ltrim($cssRel, '/');
            $cssTags .= '  <link rel="stylesheet" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">' . "\n";
        }
        if ($cssTags !== '') {
            $html = preg_replace(
                '#\s*<link\s+rel="stylesheet"\s+href="/build/css/[^"]+">\s*#i',
                "\n" . $cssTags,
                $html
            ) ?? $html;
        }
        if (!empty($entry['file'])) {
            $src = '/build/' . ltrim((string)$entry['file'], '/');
            $html = preg_replace(
                '#src="/build/js/[^"]+"#i',
                'src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '"',
                $html
            ) ?? $html;
        }
        return $html;
    }
}
