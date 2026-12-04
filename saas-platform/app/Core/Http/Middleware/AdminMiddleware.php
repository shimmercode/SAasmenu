<?php
/**
 * Super Admin Middleware
 * Enforces strict platform Super Admin role on /api/admin/* endpoints.
 */

namespace App\Core\Http\Middleware;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Core\Auth\AuthService;

class AdminMiddleware {
    public function handle(Request $request, callable $next) {
        if (!AuthService::check()) {
            return Response::unauthorized('Authentication required');
        }

        if (!AuthService::isSuperAdmin()) {
            return Response::forbidden('Super admin access required');
        }

        return $next($request);
    }
}
