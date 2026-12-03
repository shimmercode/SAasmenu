<?php
namespace App\Core\Http\Middleware;

use App\Core\Auth\AuthService;
use App\Models\Tenant;
use App\Core\Http\Request;
use App\Core\Http\Response;

class SubscriptionMiddleware {
    public function handle(Request $request, callable $next) {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::unauthorized('Authentication required');
        }
        
        $tenant = Tenant::find($tenantId);
        if (!$tenant || !$tenant->hasActiveSubscription()) {
            return Response::forbidden('Active subscription required');
        }
        
        return $next($request);
    }
}
