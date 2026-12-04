<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\Category;
use App\Services\SubscriptionService;

class CategoryController {

    public function index(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $categories = Category::whereTenant($tenantId);

        return Response::success([
            'categories' => array_map(fn($cat) => $cat->toArray(), $categories),
        ]);
    }

    public function store(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $subService = new SubscriptionService();
        if (!$subService->checkLimit($tenantId, 'categories')) {
            return Response::error('Category plan limit reached', 403);
        }

        $name = trim((string)$request->input('name', ''));
        if ($name === '') {
            return Response::error('Category name is required', 400);
        }

        $category = Category::create([
            'tenant_id' => $tenantId,
            'name' => $name,
            'description' => $request->input('description'),
            'image_path' => $request->input('image_path'),
            'sort_order' => (int)$request->input('sort_order', 0),
            'is_visible' => $request->input('is_visible', true) ? 1 : 0,
        ]);

        return Response::success($category->toArray(), 'Category created', 201);
    }

    public function show(int $id): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $category = Category::findForTenant($id, $tenantId);
        if (!$category) {
            return Response::notFound('Category not found');
        }

        return Response::success($category->toArray());
    }

    public function update(Request $request, int $id): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $category = Category::findForTenant($id, $tenantId);
        if (!$category) {
            return Response::notFound('Category not found');
        }

        $data = $request->only(['name', 'description', 'image_path', 'sort_order', 'is_visible']);
        if (array_key_exists('name', $data)) {
            $data['name'] = trim((string)$data['name']);
            if ($data['name'] === '') {
                return Response::error('Category name cannot be empty', 400);
            }
        }
        if (array_key_exists('sort_order', $data)) {
            $data['sort_order'] = (int)$data['sort_order'];
        }
        if (array_key_exists('is_visible', $data)) {
            $data['is_visible'] = $data['is_visible'] ? 1 : 0;
        }

        $category->fill($data);
        $category->save();

        return Response::success($category->toArray(), 'Category updated');
    }

    public function destroy(int $id): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::forbidden('Tenant not initialized');
        }

        $category = Category::findForTenant($id, $tenantId);
        if (!$category) {
            return Response::notFound('Category not found');
        }

        $category->delete();

        return Response::success(null, 'Category deleted');
    }
}
