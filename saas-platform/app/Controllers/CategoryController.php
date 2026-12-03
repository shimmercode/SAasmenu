<?php
namespace App\Controllers;

use App\Core\Auth\AuthService;
use App\Core\Http\Request;
use App\Core\Http\Response;
use App\Models\Category;

class CategoryController {
    
    public function index(): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::unauthorized('Authentication required');
        }
        
        $categories = Category::whereTenant($tenantId);
        
        return Response::success([
            'categories' => array_map(function($cat) {
                return $cat->toArray();
            }, $categories),
        ]);
    }
    
    public function store(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::unauthorized('Authentication required');
        }
        
        $name = $request->input('name');
        $description = $request->input('description');
        
        if (!$name) {
            return Response::error('Category name is required', 400);
        }
        
        $category = Category::create([
            'tenant_id' => $tenantId,
            'name' => $name,
            'description' => $description,
            'sort_order' => 0,
            'is_visible' => true,
        ]);
        
        return Response::success($category->toArray(), 'Category created');
    }
    
    public function show(int $id): Response {
        $category = Category::find($id);
        if (!$category) {
            return Response::notFound('Category not found');
        }
        
        return Response::success($category->toArray());
    }
    
    public function update(Request $request, int $id): Response {
        $tenantId = AuthService::tenantId();
        $category = Category::find($id);
        
        if (!$category || $category->tenant_id !== $tenantId) {
            return Response::notFound('Category not found');
        }
        
        $data = $request->all();
        unset($data['tenant_id']);
        
        $category->fill($data);
        $category->save();
        
        return Response::success($category->toArray(), 'Category updated');
    }
    
    public function destroy(int $id): Response {
        $tenantId = AuthService::tenantId();
        $category = Category::find($id);
        
        if (!$category || $category->tenant_id !== $tenantId) {
            return Response::notFound('Category not found');
        }
        
        $category->delete();
        
        return Response::success(null, 'Category deleted');
    }
}
