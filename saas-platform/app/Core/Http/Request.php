<?php
namespace App\Core\Http;

class Request {
    private string $method;
    private string $uri;
    private array $query;
    private array $post;
    private array $server;
    private array $headers;
    private array $files;
    private $body;
    
    public function __construct() {
        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->uri = $this->parseUri();
        $this->query = $_GET;
        $this->post = $_POST;
        $this->server = $_SERVER;
        $this->headers = $this->parseHeaders();
        $this->files = $_FILES;
        $this->body = json_decode(file_get_contents('php://input'), true) ?? [];
    }
    
    private function parseUri(): string {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $uri = parse_url($uri, PHP_URL_PATH);
        return rtrim($uri, '/') ?: '/';
    }
    
    private function parseHeaders(): array {
        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (strpos($key, 'HTTP_') === 0) {
                $name = str_replace('_', '-', substr($key, 5));
                $headers[$name] = $value;
            }
        }
        return $headers;
    }
    
    public function method(): string {
        return $this->method;
    }
    
    public function uri(): string {
        return $this->uri;
    }
    
    public function isMethod(string $method): bool {
        return strtoupper($this->method) === strtoupper($method);
    }
    
    public function query(string $key = null, $default = null) {
        if ($key === null) return $this->query;
        return $this->query[$key] ?? $default;
    }
    
    public function post(string $key = null, $default = null) {
        if ($key === null) return $this->post;
        return $this->post[$key] ?? $default;
    }
    
    public function input(string $key = null, $default = null) {
        $all = array_merge($this->query, $this->post, $this->body);
        if ($key === null) return $all;
        return $all[$key] ?? $default;
    }
    
    public function header(string $key, $default = null): ?string {
        $key = strtoupper(str_replace('-', '_', $key));
        return $this->headers[$key] ?? $default;
    }
    
    public function bearerToken(): ?string {
        $auth = $this->header('AUTHORIZATION');
        if ($auth && preg_match('/Bearer\s+(.+)$/i', $auth, $matches)) {
            return $matches[1];
        }
        return null;
    }
    
    public function host(): string {
        return $this->server['HTTP_HOST'] ?? 'localhost';
    }
    
    public function ip(): string {
        return $this->server['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    public function userAgent(): string {
        return $this->server['HTTP_USER_AGENT'] ?? '';
    }
    
    public function isJson(): bool {
        $contentType = $this->header('CONTENT_TYPE');
        return $contentType && strpos($contentType, 'application/json') !== false;
    }
    
    public function file(string $key): ?array {
        return $this->files[$key] ?? null;
    }
    
    public function hasFile(string $key): bool {
        return isset($this->files[$key]) && $this->files[$key]['error'] !== UPLOAD_ERR_NO_FILE;
    }
    
    public function all(): array {
        return array_merge($this->query, $this->post, $this->body);
    }
    
    public function only(array $keys): array {
        $all = $this->all();
        return array_intersect_key($all, array_flip($keys));
    }
    
    public function except(array $keys): array {
        $all = $this->all();
        return array_diff_key($all, array_flip($keys));
    }
}
