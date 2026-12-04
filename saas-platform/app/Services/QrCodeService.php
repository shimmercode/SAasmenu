<?php
namespace App\Services;

use App\Models\QrCode;
use App\Models\Tenant;

class QrCodeService {

    public function generate(Tenant $tenant, string $url, array $options = []): QrCode {
        $format = strtolower((string)($options['format'] ?? 'png'));
        if (!in_array($format, ['png', 'svg'], true)) {
            $format = 'png';
        }
        $size = max(100, min(1000, (int)($options['size'] ?? 300)));
        $errorCorrection = strtoupper((string)($options['error_correction'] ?? 'M'));
        if (!in_array($errorCorrection, ['L', 'M', 'Q', 'H'], true)) {
            $errorCorrection = 'M';
        }

        $fg = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($options['foreground_color'] ?? ''))
            ? $options['foreground_color']
            : '#000000';
        $bg = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($options['background_color'] ?? ''))
            ? $options['background_color']
            : '#FFFFFF';

        $qrData = [
            'tenant_id' => $tenant->id,
            'content' => $url,
            'format' => $format,
            'size' => $size,
            'error_correction' => $errorCorrection,
            'foreground_color' => $fg,
            'background_color' => $bg,
            'is_active' => 1,
        ];

        $qr = QrCode::create($qrData);

        $filename = "qr_{$tenant->id}_{$qr->id}.{$format}";
        $filepath = "/uploads/qr/{$filename}";

        $content = $format === 'svg'
            ? $this->generateSvg($url, $size)
            : $this->generatePng($url, $size);

        $fullPath = BASE_PATH . '/public' . $filepath;
        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }
        file_put_contents($fullPath, $content);

        $qr->file_path = $filepath;
        $qr->save();

        return $qr;
    }

    private function generateSvg(string $data, int $size): string {
        if (function_exists('curl_init')) {
            $encoded = urlencode($data);
            $apiUrl = "https://api.qrserver.com/v1/create-qr-code/?data={$encoded}&size={$size}x{$size}&format=svg";
            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
            $svg = curl_exec($ch);
            curl_close($ch);
            if (is_string($svg) && str_contains($svg, '<svg') && !preg_match('/<script/i', $svg)) {
                return $svg;
            }
        }
        return $this->generateSimpleSvg($data, $size);
    }

    private function generatePng(string $data, int $size): string {
        if (function_exists('curl_init')) {
            $encoded = urlencode($data);
            $apiUrl = "https://api.qrserver.com/v1/create-qr-code/?data={$encoded}&size={$size}x{$size}&format=png";
            $ch = curl_init($apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
            $png = curl_exec($ch);
            curl_close($ch);
            if (is_string($png) && str_starts_with($png, "\x89PNG\r\n\x1a\n")) {
                return $png;
            }
        }
        return $this->generateFallbackPng($data, $size);
    }

    private function generateSimpleSvg(string $data, int $size): string {
        $hash = htmlspecialchars(substr(hash('sha256', $data), 0, 12), ENT_QUOTES, 'UTF-8');
        $safeSize = (int)$size;
        return '<?xml version="1.0" encoding="UTF-8"?>'
            . "<svg xmlns='http://www.w3.org/2000/svg' width='{$safeSize}' height='{$safeSize}' viewBox='0 0 {$safeSize} {$safeSize}'>"
            . "<rect width='{$safeSize}' height='{$safeSize}' fill='#FFFFFF'/>"
            . "<text x='50%' y='50%' text-anchor='middle' dy='.3em' font-family='monospace' font-size='12' fill='#000000'>QR:{$hash}</text>"
            . '</svg>';
    }

    private function generateFallbackPng(string $data, int $size): string {
        if (!function_exists('imagecreatetruecolor')) {
            // Minimal valid 1x1 PNG fallback when GD is unavailable
            return (string)base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aW0cAAAAASUVORK5CYII=');
        }

        $img = imagecreatetruecolor($size, $size);
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        imagefill($img, 0, 0, $white);
        imagestring($img, 5, (int)max(4, $size / 2 - 32), (int)($size / 2), 'QR Code', $black);

        ob_start();
        imagepng($img);
        $png = (string)ob_get_clean();
        imagedestroy($img);

        return $png;
    }

    public function download(int $qrId, ?int $tenantId = null): ?string {
        $qr = QrCode::find($qrId);
        if (!$qr || ($tenantId !== null && (int)$qr->tenant_id !== $tenantId)) {
            return null;
        }

        $qrDir = realpath(BASE_PATH . '/public/uploads/qr');
        $candidate = BASE_PATH . '/public' . $qr->file_path;
        $realFile = realpath($candidate);

        if ($qrDir === false || $realFile === false || !str_starts_with($realFile, $qrDir . DIRECTORY_SEPARATOR) || !is_file($realFile)) {
            return null;
        }

        return $realFile;
    }
}
