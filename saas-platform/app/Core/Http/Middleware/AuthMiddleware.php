<?php
/**
 * Authentication Middleware
 */

namespace App\Core\Http\Middleware;

use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Core\Auth\AuthService;

class AuthMiddleware {
    public function handle(Request $request, callable $next) {
        if (!AuthService::check()) {
            return Response::unauthorized('Authentication required');
        }

        // Cross-origin CSRF guard on state-changing requests when browser supplies Origin
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            $origin = (string)$request->header('Origin', '');
            $host = $request->host();
            if ($origin !== '' && $host !== '') {
                $originHost = strtolower((string)parse_url($origin, PHP_URL_HOST));
                $originPort = parse_url($origin, PHP_URL_PORT);
                $originAuthority = $originPort ? "{$originHost}:{$originPort}" : $originHost;
                $hostNoPort = $request->hostWithoutPort();
                if ($originHost !== '' && $originAuthority !== $host && $originHost !== $hostNoPort) {
                    return Response::forbidden('Cross-origin request rejected');
                }
            }
        }

        return $next($request);
    }
}
