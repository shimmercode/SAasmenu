<?php
namespace App\Core\Http\Middleware;

use App\Models\Tenant;
use App\Core\Http\Request;
use App\Core\Http\Response;

class TenantMiddleware {
    public function handle(Request $request, callable $next) {
        $host = $request->host();
        $subdomain = $this->extractSubdomain($host);
        
        $tenant = null;
        if ($subdomain) {
            $tenant = Tenant::findBySubdomain($subdomain);
        }
        
        if (!$tenant) {
            $tenant = Tenant::findByDomain($host);
        }
        
        if (!$tenant) {
            return Response::notFound('Tenant not found');
        }
        
        if (!$tenant->isActive()) {
            return Response::forbidden('Tenant is not active');
        }
        
        // Store tenant in request context
        $GLOBALS['current_tenant'] = $tenant;
        
        return $next($request);
    }
    
    private function extractSubdomain(string $host): ?string {
        $parts = explode('.', $host);
        if (count($parts) >= 3) {
            return $parts[0];
        }
        return null;
    }
}
