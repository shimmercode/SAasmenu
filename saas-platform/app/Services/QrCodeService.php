<?php
namespace App\Services;

use App\Models\QrCode;
use App\Models\Tenant;

class QrCodeService {
    
    public function generate(Tenant $tenant, string $url, array $options = []): QrCode {
        $format = $options['format'] ?? 'png';
        $size = $options['size'] ?? 300;
        $errorCorrection = $options['error_correction'] ?? 'M';
        
        $qrData = [
            'tenant_id' => $tenant->id,
            'content' => $url,
            'format' => $format,
            'size' => $size,
            'error_correction' => $errorCorrection,
            'foreground_color' => $options['foreground_color'] ?? '#000000',
            'background_color' => $options['background_color'] ?? '#FFFFFF',
            'is_active' => true,
        ];
        
        $qr = QrCode::create($qrData);
        
        $filename = "qr_{$tenant->id}_{$qr->id}.{$format}";
        $filepath = "/uploads/qr/{$filename}";
        
        if ($format === 'svg') {
            $content = $this->generateSvg($url, $size);
        } else {
            $content = $this->generatePng($url, $size);
        }
        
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
        $encoded = urlencode($data);
        $apiUrl = "https://api.qrserver.com/v1/create-qr-code/?data={$encoded}&size={$size}x{$size}&format=svg";
        
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $svg = curl_exec($ch);
        curl_close($ch);
        
        if (!$svg) {
            return $this->generateSimpleSvg($data, $size);
        }
        
        return $svg;
    }
    
    private function generatePng(string $data, int $size): string {
        $encoded = urlencode($data);
        $apiUrl = "https://api.qrserver.com/v1/create-qr-code/?data={$encoded}&size={$size}x{$size}&format=png";
        
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $png = curl_exec($ch);
        curl_close($ch);
        
        if (!$png) {
            return $this->generateFallbackPng($data, $size);
        }
        
        return $png;
    }
    
    private function generateSimpleSvg(string $data, int $size): string {
        $hash = md5($data);
        $svg = '<?xml version="1.0" encoding="UTF-8"?>';
        $svg .= "<svg xmlns='http://www.w3.org/2000/svg' width='{$size}' height='{$size}'>";
        $svg .= "<rect width='{$size}' height='{$size}' fill='#fff'/>";
        $svg .= "<text x='50%' y='50%' text-anchor='middle' dy='.3em' font-size='12'>QR: {$hash}</text>";
        $svg .= '</svg>';
        return $svg;
    }
    
    private function generateFallbackPng(string $data, int $size): string {
        if (!function_exists('imagecreatetruecolor')) {
            return '';
        }
        
        $img = imagecreatetruecolor($size, $size);
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        imagefill($img, 0, 0, $white);
        imagestring($img, 5, $size/2 - 20, $size/2, 'QR Code', $black);
        
        ob_start();
        imagepng($img);
        $data = ob_get_clean();
        imagedestroy($img);
        
        return $data;
    }
    
    public function download(int $qrId, string $format = 'png'): ?string {
        $qr = QrCode::find($qrId);
        if (!$qr) return null;
        
        $path = BASE_PATH . '/public' . $qr->file_path;
        if (!file_exists($path)) return null;
        
        return $path;
    }
}
