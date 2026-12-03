<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\Product;

class ProductController {
    
    public function index(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::unauthorized('Authentication required');
        }
        
        $categoryId = $request->query('category_id');
        $products = Product::whereTenant($tenantId, $categoryId);
        
        return Response::success([
            'products' => array_map(function($prod) {
                return $prod->toArray();
            }, $products),
        ]);
    }
    
    private function sanitizeJsonPayload(array $data): array {
        foreach (['ingredients', 'allergens'] as $field) {
            if (array_key_exists($field, $data) && is_array($data[$field])) {
                $data[$field] = json_encode(array_values($data[$field]), JSON_UNESCAPED_UNICODE);
            }
        }
        if (array_key_exists('nutrition_info', $data)) {
            $nut = $data['nutrition_info'];
            if ($nut === null || $nut === '' || $nut === []) {
                $data['nutrition_info'] = null;
            } elseif (is_array($nut)) {
                $data['nutrition_info'] = json_encode($nut, JSON_UNESCAPED_UNICODE);
            } elseif (is_string($nut)) {
                $decoded = json_decode($nut, true);
                $data['nutrition_info'] = is_array($decoded) ? json_encode($decoded, JSON_UNESCAPED_UNICODE) : null;
            } else {
                $data['nutrition_info'] = null;
            }
        }
        return $data;
    }

    public function store(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::unauthorized('Authentication required');
        }
        
        $data = $this->sanitizeJsonPayload($request->all());
        $data['tenant_id'] = $tenantId;
        
        $product = Product::create($data);
        
        return Response::success($product->toArray(), 'Product created');
    }
    
    public function show(int $id): Response {
        $tenantId = AuthService::tenantId();
        $product = Product::find($id);
        if (!$product || (int)$product->tenant_id !== (int)$tenantId) {
            return Response::notFound('Product not found');
        }
        
        return Response::success($product->toArray());
    }
    
    public function update(Request $request, int $id): Response {
        $tenantId = AuthService::tenantId();
        $product = Product::find($id);
        
        if (!$product || (int)$product->tenant_id !== (int)$tenantId) {
            return Response::notFound('Product not found');
        }
        
        $data = $this->sanitizeJsonPayload($request->all());
        unset($data['tenant_id']);
        
        $product->fill($data);
        $product->save();
        
        return Response::success($product->toArray(), 'Product updated');
    }
    
    public function destroy(int $id): Response {
        $tenantId = AuthService::tenantId();
        $product = Product::find($id);
        
        if (!$product || $product->tenant_id !== $tenantId) {
            return Response::notFound('Product not found');
        }
        
        $product->delete();
        
        return Response::success(null, 'Product deleted');
    }
}
