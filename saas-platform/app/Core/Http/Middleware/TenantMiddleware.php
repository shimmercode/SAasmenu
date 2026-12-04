<?php
/**
 * Tenant Middleware
 * Identifies tenant from subdomain or verified custom domain.
 */

namespace App\Core\Http\Middleware;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\Tenant;

class TenantMiddleware {
    public function handle(Request $request, callable $next) {
        $host = $request->hostWithoutPort();
        if ($host === '') {
            return Response::error('Invalid host', 400);
        }

        $tenant = Tenant::resolveByHost($host);
        if (!$tenant) {
            return Response::notFound('Store not found');
        }

        if (!$tenant->isActive()) {
            return Response::forbidden('Store is suspended or inactive');
        }

        $request->setAttribute('tenant', $tenant);
        app()->instance('tenant', $tenant);

        return $next($request);
    }
}
