<?php
/**
 * HTTP Response Handler
 */

namespace App\Core\Http;

class Response {
    private string $content;
    private int $statusCode;
    private array $headers;
    private ?string $filePath = null;

    public function __construct($content = '', int $statusCode = 200, array $headers = []) {
        $this->content = is_string($content) ? $content : (string)$content;
        $this->statusCode = ($statusCode >= 100 && $statusCode <= 599) ? $statusCode : 500;
        $this->headers = $headers;
    }

    public static function json($data, int $statusCode = 200, array $headers = []): self {
        $headers['Content-Type'] = 'application/json; charset=utf-8';
        $headers['X-Content-Type-Options'] = 'nosniff';
        $encoded = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($encoded === false) {
            $encoded = json_encode(['success' => false, 'error' => 'JSON encoding failed']);
            $statusCode = 500;
        }
        return new self($encoded, $statusCode, $headers);
    }

    public static function success($data = null, string $message = 'Success', int $statusCode = 200): self {
        return self::json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    public static function error(string $message, int $statusCode = 400, ?array $errors = null): self {
        $payload = [
            'success' => false,
            'error' => $message,
            'status' => $statusCode,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return self::json($payload, $statusCode);
    }

    public static function unauthorized(string $message = 'Unauthorized'): self {
        return self::error($message, 401);
    }

    public static function forbidden(string $message = 'Forbidden'): self {
        return self::error($message, 403);
    }

    public static function notFound(string $message = 'Not found'): self {
        return self::error($message, 404);
    }

    public static function methodNotAllowed(array $allowedMethods = [], string $message = 'Method not allowed'): self {
        $headers = [];
        if (!empty($allowedMethods)) {
            $headers['Allow'] = implode(', ', array_unique($allowedMethods));
        }
        return self::json([
            'success' => false,
            'error' => $message,
            'status' => 405,
        ], 405, $headers);
    }

    public static function validationError(array $errors): self {
        return self::error('Validation failed', 422, $errors);
    }

    public static function redirect(string $url, int $statusCode = 302): self {
        return new self('', $statusCode, ['Location' => $url]);
    }

    public static function html(string $html, int $statusCode = 200): self {
        return new self($html, $statusCode, [
            'Content-Type' => 'text/html; charset=utf-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public static function fileDownload(string $filePath, string $contentType, string $filename): self {
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        $response = new self('', 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'attachment; filename="' . $safeName . '"',
            'Content-Length' => (string)(is_file($filePath) ? filesize($filePath) : 0),
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->filePath = $filePath;
        return $response;
    }

    public function header(string $name, string $value): self {
        $this->headers[$name] = $value;
        return $this;
    }

    public function getStatusCode(): int {
        return $this->statusCode;
    }

    public function getContent(): string {
        if ($this->filePath !== null && is_file($this->filePath)) {
            return (string)file_get_contents($this->filePath);
        }
        return $this->content;
    }

    public function getHeaders(): array {
        return $this->headers;
    }

    public function send(): void {
        if (!headers_sent()) {
            http_response_code($this->statusCode);
            foreach ($this->headers as $name => $value) {
                header("{$name}: {$value}");
            }
        }
        if ($this->filePath !== null && is_file($this->filePath)) {
            readfile($this->filePath);
            return;
        }
        echo $this->content;
    }
}
