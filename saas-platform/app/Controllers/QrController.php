<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\QrCodeService;
use App\Models\QrCode;
use App\Core\Auth\AuthService;

class QrController {
    
    public function index(): Response {
        $tenantId = AuthService::tenantId();
        
        $codes = QrCode::where('tenant_id', $tenantId);
        
        return Response::success([
            'qr_codes' => array_map(fn($q) => $q->toArray(), $codes),
        ]);
    }
    
    public function generate(Request $request): Response {
        $tenantId = AuthService::tenantId();
        $tenant = \App\Models\Tenant::find($tenantId);
        
        $url = $request->input('url');
        if (!$url) {
            $url = "https://{$tenant->subdomain}.menusaas.ir";
        }
        
        $options = [
            'format' => $request->input('format', 'png'),
            'size' => (int)$request->input('size', 300),
        ];
        
        $service = new QrCodeService();
        $qr = $service->generate($tenant, $url, $options);
        
        return Response::success([
            'qr' => $qr->toArray(),
            'url' => $qr->file_path,
        ]);
    }
    
    public function download(int $id, Request $request): Response {
        $tenantId = AuthService::tenantId();
        $qr = QrCode::find($id);
        
        if (!$qr || $qr->tenant_id !== $tenantId) {
            return Response::error('Not found', 404);
        }
        
        $service = new QrCodeService();
        $path = $service->download($id);
        
        if (!$path) {
            return Response::error('File not found', 404);
        }
        
        $format = $request->query('format', 'png');
        $filename = "qr_{$tenantId}.{$format}";
        
        header('Content-Type: image/' . $format);
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        readfile($path);
        exit;
    }
}
