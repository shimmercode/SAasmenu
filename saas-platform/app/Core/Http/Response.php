<?php
namespace App\Core\Http;

class Response {
    private int $statusCode;
    private array $headers;
    private $content;
    
    public function __construct($content = '', int $statusCode = 200, array $headers = []) {
        $this->content = $content;
        $this->statusCode = $statusCode;
        $this->headers = $headers;
    }
    
    public static function json($data, int $statusCode = 200): self {
        return new self(
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
            $statusCode,
            ['Content-Type' => 'application/json; charset=utf-8']
        );
    }
    
    public static function html(string $html, int $statusCode = 200): self {
        return new self($html, $statusCode, ['Content-Type' => 'text/html; charset=utf-8']);
    }
    
    public static function redirect(string $url, int $statusCode = 302): self {
        return new self('', $statusCode, ['Location' => $url]);
    }
    
    public static function notFound(string $message = 'Not Found'): self {
        return self::json(['error' => $message, 'status' => 404], 404);
    }
    
    public static function forbidden(string $message = 'Forbidden'): self {
        return self::json(['error' => $message, 'status' => 403], 403);
    }
    
    public static function unauthorized(string $message = 'Unauthorized'): self {
        return self::json(['error' => $message, 'status' => 401], 401);
    }
    
    public static function serverError(string $message = 'Internal Server Error'): self {
        return self::json(['error' => $message, 'status' => 500], 500);
    }
    
    public static function badRequest(string $message = 'Bad Request'): self {
        return self::json(['error' => $message, 'status' => 400], 400);
    }
    
    public static function success($data = null, string $message = 'Success'): self {
        return self::json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ]);
    }
    
    public static function error(string $message, int $statusCode = 400, $data = null): self {
        return self::json([
            'success' => false,
            'error' => $message,
            'data' => $data,
        ], $statusCode);
    }
    
    public function send(): void {
        http_response_code($this->statusCode);
        
        foreach ($this->headers as $name => $value) {
            header("{$name}: {$value}");
        }
        
        echo $this->content;
    }
    
    public function getStatusCode(): int {
        return $this->statusCode;
    }
    
    public function getHeaders(): array {
        return $this->headers;
    }
    
    public function getContent() {
        return $this->content;
    }
}
