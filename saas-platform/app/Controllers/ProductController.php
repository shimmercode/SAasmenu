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
    
    public function store(Request $request): Response {
        $tenantId = AuthService::tenantId();
        if (!$tenantId) {
            return Response::unauthorized('Authentication required');
        }
        
        $data = $request->all();
        $data['tenant_id'] = $tenantId;
        
        $product = Product::create($data);
        
        return Response::success($product->toArray(), 'Product created');
    }
    
    public function show(int $id): Response {
        $product = Product::find($id);
        if (!$product) {
            return Response::notFound('Product not found');
        }
        
        return Response::success($product->toArray());
    }
    
    public function update(Request $request, int $id): Response {
        $tenantId = AuthService::tenantId();
        $product = Product::find($id);
        
        if (!$product || $product->tenant_id !== $tenantId) {
            return Response::notFound('Product not found');
        }
        
        $data = $request->all();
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
