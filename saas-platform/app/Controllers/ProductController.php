<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\Product;
use App\Models\Category;
use App\Services\SubscriptionService;

class ProductController {

    private const ALLOWED_FIELDS = [
        'category_id', 'name', 'description', 'price', 'image_path',
        'ingredients', 'allergens', 'nutrition_info',
        'sort_order', 'is_visible', 'is_available', 'is_featured',
    ];

    public function index(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $categoryId = $request->query('category_id');
        $catIdInt = ($categoryId !== null && $categoryId !== '') ? (int)$categoryId : null;
        $products = Product::whereTenant($tenantId, $catIdInt);

        return Response::success([
            'products' => array_map(fn($prod) => $prod->toArray(), $products),
        ]);
    }

    private function sanitizeJsonPayload(array $data): array {
        foreach (['ingredients', 'allergens'] as $field) {
            if (array_key_exists($field, $data)) {
                if (is_array($data[$field])) {
                    $data[$field] = json_encode(array_values($data[$field]), JSON_UNESCAPED_UNICODE);
                } elseif ($data[$field] === null || $data[$field] === '') {
                    $data[$field] = null;
                }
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
        foreach (['is_visible', 'is_available', 'is_featured'] as $boolField) {
            if (array_key_exists($boolField, $data)) {
                $data[$boolField] = $data[$boolField] ? 1 : 0;
            }
        }
        if (array_key_exists('sort_order', $data)) {
            $data['sort_order'] = (int)$data['sort_order'];
        }
        return $data;
    }

    public function store(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $subService = new SubscriptionService();
        if (!$subService->checkLimit($tenantId, 'products')) {
            return Response::error('Product plan limit reached', 403);
        }

        $data = $this->sanitizeJsonPayload($request->only(self::ALLOWED_FIELDS));

        $name = trim((string)($data['name'] ?? ''));
        if ($name === '') {
            return Response::error('Product name is required', 400);
        }
        $data['name'] = $name;

        $categoryId = (int)($data['category_id'] ?? 0);
        if ($categoryId <= 0 || !Category::findForTenant($categoryId, $tenantId)) {
            return Response::error('Valid tenant category_id is required', 400);
        }
        $data['category_id'] = $categoryId;

        if (!isset($data['price']) || !is_numeric($data['price']) || (float)$data['price'] < 0) {
            return Response::error('Valid non-negative price is required', 400);
        }
        $data['price'] = (float)$data['price'];

        $data['tenant_id'] = $tenantId;

        $product = Product::create($data);

        return Response::success($product->toArray(), 'Product created', 201);
    }

    public function show(int $id): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $product = Product::findForTenant($id, $tenantId);
        if (!$product) {
            return Response::notFound('Product not found');
        }

        return Response::success($product->toArray());
    }

    public function update(Request $request, int $id): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $product = Product::findForTenant($id, $tenantId);
        if (!$product) {
            return Response::notFound('Product not found');
        }

        $data = $this->sanitizeJsonPayload($request->only(self::ALLOWED_FIELDS));

        if (array_key_exists('name', $data)) {
            $data['name'] = trim((string)$data['name']);
            if ($data['name'] === '') {
                return Response::error('Product name cannot be empty', 400);
            }
        }

        if (array_key_exists('category_id', $data)) {
            $catId = (int)$data['category_id'];
            if ($catId <= 0 || !Category::findForTenant($catId, $tenantId)) {
                return Response::error('Category does not belong to tenant', 403);
            }
            $data['category_id'] = $catId;
        }

        if (array_key_exists('price', $data)) {
            if (!is_numeric($data['price']) || (float)$data['price'] < 0) {
                return Response::error('Valid non-negative price is required', 400);
            }
            $data['price'] = (float)$data['price'];
        }

        $product->fill($data);
        $product->save();

        return Response::success($product->toArray(), 'Product updated');
    }

    public function destroy(int $id): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $product = Product::findForTenant($id, $tenantId);
        if (!$product) {
            return Response::notFound('Product not found');
        }

        $product->delete();

        return Response::success(null, 'Product deleted');
    }
}
