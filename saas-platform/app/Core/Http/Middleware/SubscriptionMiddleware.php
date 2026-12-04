<?php
/**
 * Subscription Middleware
 */

namespace App\Core\Http\Middleware;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Core\Auth\AuthService;
use App\Models\Tenant;

class SubscriptionMiddleware {
    public function handle(Request $request, callable $next) {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $tenant = Tenant::find($tenantId);
        if (!$tenant || !$tenant->hasActiveSubscription()) {
            return Response::error('Active subscription required', 402);
        }

        return $next($request);
    }
}
