<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\MediaService;
use App\Core\Auth\AuthService;

class MediaController {

    public function index(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $limit = max(1, min(200, (int)$request->query('limit', 50)));

        $service = new MediaService();
        $files = $service->getForTenant($tenantId, $limit);
        $storageUsed = $service->getStorageUsed($tenantId);

        return Response::success([
            'files' => array_map(fn($f) => $f->toArray(), $files),
            'storage_used' => $storageUsed,
        ]);
    }

    public function upload(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        if (!$request->hasFile('file')) {
            return Response::error('No file uploaded', 400);
        }

        $file = $request->file('file');
        $service = new MediaService();

        $result = $service->upload($file, $tenantId, AuthService::id());

        return $result['success']
            ? Response::success($result, 'File uploaded')
            : Response::error($result['message'], 400);
    }

    public function delete(int $id): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $service = new MediaService();
        $result = $service->delete($id, $tenantId);

        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 404);
    }
}
