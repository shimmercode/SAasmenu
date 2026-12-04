<?php
/**
 * HTTP Request Handler
 */

namespace App\Core\Http;

class Request {
    private array $query;
    private array $body;
    private array $headers;
    private array $cookies;
    private array $files;
    private array $server;
    private array $attributes = [];
    private string $rawBody;
    private bool $invalidJson = false;

    public function __construct(
        ?array $query = null,
        ?array $body = null,
        ?array $headers = null,
        ?array $cookies = null,
        ?array $files = null,
        ?array $server = null,
        ?string $rawBody = null
    ) {
        $this->server = $server ?? $_SERVER;
        $this->query = $query ?? $_GET;
        $this->cookies = $cookies ?? $_COOKIE;
        $this->files = $files ?? $_FILES;
        $this->headers = $headers ?? $this->parseHeaders($this->server);
        $this->rawBody = $rawBody ?? ((PHP_SAPI !== 'cli') ? (string)file_get_contents('php://input') : '');
        $this->body = $body ?? $this->parseBody();
    }

    private function parseHeaders(array $server): array {
        $headers = [];
        foreach ($server as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name = strtoupper(str_replace('-', '_', substr($key, 5)));
                $headers[$name] = (string)$value;
            }
        }
        if (isset($server['CONTENT_TYPE'])) {
            $headers['CONTENT_TYPE'] = (string)$server['CONTENT_TYPE'];
        }
        if (isset($server['CONTENT_LENGTH'])) {
            $headers['CONTENT_LENGTH'] = (string)$server['CONTENT_LENGTH'];
        }
        if (!isset($headers['AUTHORIZATION']) && isset($server['REDIRECT_HTTP_AUTHORIZATION'])) {
            $headers['AUTHORIZATION'] = (string)$server['REDIRECT_HTTP_AUTHORIZATION'];
        }
        return $headers;
    }

    private function parseBody(): array {
        if ($this->isJson()) {
            if (trim($this->rawBody) === '') {
                return [];
            }
            $data = json_decode($this->rawBody, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
                $this->invalidJson = true;
                return [];
            }
            return $data;
        }

        if (!empty($_POST) && $this->server === $_SERVER) {
            return $_POST;
        }

        $method = $this->method();
        if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true) && $this->rawBody !== '') {
            $contentType = strtolower((string)$this->header('Content-Type', ''));
            if ($contentType === '' || str_contains($contentType, 'application/x-www-form-urlencoded')) {
                $parsed = [];
                parse_str($this->rawBody, $parsed);
                return is_array($parsed) ? $parsed : [];
            }
        }

        return $_POST;
    }

    public function hasInvalidJson(): bool {
        return $this->invalidJson;
    }

    public function rawBody(): string {
        return $this->rawBody;
    }

    public function method(): string {
        $method = strtoupper((string)($this->server['REQUEST_METHOD'] ?? 'GET'));
        if ($method === 'POST') {
            $override = $this->header('X-HTTP-Method-Override') ?: ($this->body['_method'] ?? null);
            if (is_string($override) && in_array(strtoupper($override), ['PUT', 'PATCH', 'DELETE'], true)) {
                return strtoupper($override);
            }
        }
        return $method;
    }

    public function uri(): string {
        $rawUri = (string)($this->server['REQUEST_URI'] ?? '/');
        $path = parse_url($rawUri, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            $path = '/';
        }

        $scriptDir = str_replace('\\', '/', dirname((string)($this->server['SCRIPT_NAME'] ?? '')));
        if ($scriptDir !== '/' && $scriptDir !== '.' && $scriptDir !== '' && str_starts_with($path, $scriptDir)) {
            $path = substr($path, strlen($scriptDir)) ?: '/';
        }

        $path = '/' . ltrim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/') ?: '/';
        }
        return $path;
    }

    public function host(): string {
        return strtolower(trim((string)($this->header('Host') ?? ($this->server['HTTP_HOST'] ?? ''))));
    }

    public function hostWithoutPort(): string {
        return preg_replace('/:\d+$/', '', $this->host());
    }

    public function isJson(): bool {
        $contentType = strtolower((string)$this->header('Content-Type', ''));
        return str_contains($contentType, 'application/json') || str_contains($contentType, '+json');
    }

    public function wantsJson(): bool {
        $accept = strtolower((string)$this->header('Accept', ''));
        return str_contains($accept, 'application/json') || str_starts_with($this->uri(), '/api');
    }

    public function query(?string $key = null, $default = null) {
        if ($key === null) {
            return $this->query;
        }
        return $this->query[$key] ?? $default;
    }

    public function input(?string $key = null, $default = null) {
        if ($key === null) {
            return array_merge($this->query, $this->body);
        }
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    public function all(): array {
        return array_merge($this->query, $this->body);
    }

    public function only(array $keys): array {
        $all = $this->all();
        $result = [];
        foreach ($keys as $key) {
            if (array_key_exists($key, $all)) {
                $result[$key] = $all[$key];
            }
        }
        return $result;
    }

    public function header(string $key, $default = null) {
        $normalized = strtoupper(str_replace('-', '_', $key));
        return $this->headers[$normalized] ?? $default;
    }

    public function cookie(string $key, $default = null) {
        return $this->cookies[$key] ?? $default;
    }

    public function file(string $key) {
        return $this->files[$key] ?? null;
    }

    public function hasFile(string $key): bool {
        return isset($this->files[$key])
            && is_array($this->files[$key])
            && ($this->files[$key]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK;
    }

    public function ip(): string {
        return (string)($this->server['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    public function userAgent(): string {
        return (string)($this->header('User-Agent', ''));
    }

    public function bearerToken(): ?string {
        $header = $this->header('Authorization');
        if (is_string($header) && preg_match('/Bearer\s+(\S+)/i', $header, $matches)) {
            return $matches[1];
        }
        return null;
    }

    public function setAttribute(string $key, $value): void {
        $this->attributes[$key] = $value;
    }

    public function getAttribute(string $key, $default = null) {
        return $this->attributes[$key] ?? $default;
    }
}
