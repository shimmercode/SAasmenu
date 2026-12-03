<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\Restaurant;

class RestaurantController {
    
    public function show(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::unauthorized('Authentication required');
        }
        
        $restaurants = Restaurant::where('tenant_id', $tenantId);
        $restaurant = $restaurants[0] ?? null;
        
        if (!$restaurant) {
            return Response::notFound('Restaurant not found');
        }
        
        return Response::success($restaurant->toArray());
    }
    
    public function update(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::unauthorized('Authentication required');
        }
        
        $restaurants = Restaurant::where('tenant_id', $tenantId);
        $restaurant = $restaurants[0] ?? null;
        
        $data = $request->all();
        unset($data['tenant_id']);
        
        if ($restaurant) {
            $restaurant->fill($data);
            $restaurant->save();
        } else {
            $data['tenant_id'] = $tenantId;
            $restaurant = Restaurant::create($data);
        }
        
        return Response::success($restaurant->toArray(), 'Restaurant updated');
    }
}
