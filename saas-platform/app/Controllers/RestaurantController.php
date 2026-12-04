<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\Restaurant;

class RestaurantController {

    private const ALLOWED_FIELDS = [
        'name', 'name_en', 'description', 'logo_path', 'cover_path',
        'address', 'phone', 'email', 'website', 'instagram', 'telegram',
        'whatsapp', 'working_hours',
    ];

    public function show(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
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
            return Response::forbidden('Tenant not initialized');
        }

        $restaurants = Restaurant::where('tenant_id', $tenantId);
        $restaurant = $restaurants[0] ?? null;

        $data = $request->only(self::ALLOWED_FIELDS);
        if (isset($data['name'])) {
            $data['name'] = trim((string)$data['name']);
            if ($data['name'] === '') {
                return Response::error('Restaurant name cannot be empty', 400);
            }
        }
        if (isset($data['working_hours']) && is_array($data['working_hours'])) {
            $data['working_hours'] = json_encode($data['working_hours'], JSON_UNESCAPED_UNICODE);
        }

        if ($restaurant) {
            $restaurant->fill($data);
            $restaurant->save();
        } else {
            if (empty($data['name'])) {
                return Response::error('Restaurant name is required', 400);
            }
            $data['tenant_id'] = $tenantId;
            $restaurant = Restaurant::create($data);
        }

        return Response::success($restaurant->toArray(), 'Restaurant updated');
    }
}
