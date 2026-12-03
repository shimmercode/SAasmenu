<?php
namespace App\Controllers;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Services\DomainService;
use App\Core\Auth\AuthService;

class DomainController {
    
    public function index(): Response {
        $tenantId = AuthService::tenantId();
        
        $service = new DomainService();
        $domains = $service->getForTenant($tenantId);
        
        return Response::success([
            'domains' => array_map(fn($d) => $d->toArray(), $domains),
        ]);
    }
    
    public function create(Request $request): Response {
        $tenantId = AuthService::tenantId();
        $tenant = \App\Models\Tenant::find($tenantId);
        
        $type = $request->input('type');
        
        $service = new DomainService();
        
        if ($type === 'subdomain') {
            $subdomain = $request->input('subdomain');
            $result = $service->createSubdomain($tenant, $subdomain);
        } else {
            $domain = $request->input('domain');
            $result = $service->addCustomDomain($tenant, $domain);
        }
        
        return $result['success']
            ? Response::success($result, 'Domain created')
            : Response::error($result['message'], 400);
    }
    
    public function verify(int $id): Response {
        $tenantId = AuthService::tenantId();
        
        $service = new DomainService();
        $result = $service->verifyDomain($id);
        
        return $result['success']
            ? Response::success($result)
            : Response::error($result['message'], 400);
    }
}
