<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Response;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Subscription;
use App\Models\Payment;

class AdminController {
    
    public function dashboard(): Response {
        if (!AuthService::isSuperAdmin()) {
            return Response::forbidden('Super admin access required');
        }
        
        $stats = [
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::count('status = :status', ['status' => 'active']),
            'total_users' => User::count(),
            'active_subscriptions' => Subscription::count('status = :status', ['status' => 'active']),
        ];
        
        return Response::success($stats);
    }
    
    public function tenants(): Response {
        if (!AuthService::isSuperAdmin()) {
            return Response::forbidden('Super admin access required');
        }
        
        $tenants = Tenant::all();
        
        return Response::success([
            'tenants' => array_map(function($t) {
                return $t->toArray();
            }, $tenants),
        ]);
    }
}
