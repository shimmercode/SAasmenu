<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\QrCodeService;
use App\Models\QrCode;
use App\Models\Tenant;
use App\Core\Auth\AuthService;

class QrController {

    public function index(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $codes = QrCode::where('tenant_id', $tenantId);

        return Response::success([
            'qr_codes' => array_map(fn($q) => $q->toArray(), $codes),
        ]);
    }

    public function generate(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            return Response::notFound('Tenant not found');
        }

        $url = trim((string)$request->input('url', ''));
        if ($url === '') {
            $url = tenant_menu_url($tenant);
        } elseif (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url)) {
            return Response::error('Invalid URL for QR code', 400);
        }

        $format = strtolower((string)$request->input('format', 'png'));
        if (!in_array($format, ['png', 'svg'], true)) {
            $format = 'png';
        }

        $options = [
            'format' => $format,
            'size' => max(100, min(1000, (int)$request->input('size', 300))),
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
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $qr = QrCode::findForTenant($id, $tenantId);
        if (!$qr) {
            return Response::notFound('QR code not found');
        }

        $service = new QrCodeService();
        $path = $service->download($id, $tenantId);

        if (!$path) {
            return Response::notFound('File not found');
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $format = in_array($ext, ['png', 'svg'], true) ? $ext : 'png';
        $contentType = $format === 'svg' ? 'image/svg+xml' : 'image/png';
        $filename = "qr_{$tenantId}_{$qr->id}.{$format}";

        return Response::fileDownload($path, $contentType, $filename);
    }
}
