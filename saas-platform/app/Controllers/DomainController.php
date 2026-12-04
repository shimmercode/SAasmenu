<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\DomainService;
use App\Core\Auth\AuthService;
use App\Models\Tenant;

class DomainController {

    public function index(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $service = new DomainService();
        $domains = $service->getForTenant($tenantId);

        return Response::success([
            'domains' => array_map(fn($d) => $d->toArray(), $domains),
        ]);
    }

    public function create(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            return Response::notFound('Tenant not found');
        }

        $type = (string)$request->input('type', 'custom');
        $service = new DomainService();

        if ($type === 'subdomain') {
            $subdomain = (string)$request->input('subdomain', '');
            $result = $service->createSubdomain($tenant, $subdomain);
        } elseif ($type === 'custom') {
            $domain = (string)$request->input('domain', '');
            $result = $service->addCustomDomain($tenant, $domain);
        } else {
            return Response::error('Invalid domain type', 400);
        }

        return $result['success']
            ? Response::success($result, 'Domain created')
            : Response::error($result['message'], 400);
    }

    public function verify(int $id): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $service = new DomainService();
        $result = $service->verifyDomain($id, $tenantId);

        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
}
