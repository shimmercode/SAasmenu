<?php
namespace App\Core\Http\Middleware;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;

class AuthMiddleware {
    public function handle(Request $request, callable $next) {
        if (!AuthService::check()) {
            return Response::unauthorized('Authentication required');
        }
        return $next($request);
    }
}
