<?php
/**
 * Theme Renderer Service
 */

namespace App\Services;

use App\Models\Tenant;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreTheme;
use App\Models\Theme;

class ThemeRenderer {
    
    public function render(Tenant $tenant): string {
        $storeTheme = StoreTheme::forTenant($tenant->id);
        if (!$storeTheme) {
            return $this->renderError('قالب فعالی انتخاب نشده است');
        }
        
        $theme = Theme::find($storeTheme->theme_id);
        if (!$theme || !$theme->is_active) {
            return $this->renderError('قالب در دسترس نیست');
        }
        
        $restaurant = Restaurant::where('tenant_id', $tenant->id)[0] ?? null;
        if (!$restaurant || !$restaurant->is_published) {
            return $this->renderError('منو منتشر نشده است');
        }
        
        $data = [
            'restaurant' => $restaurant->toArray(),
            'categories' => $this->getMenuData($tenant->id),
            'theme' => $theme->toArray(),
            'settings' => json_decode($storeTheme->custom_settings ?? '{}', true),
        ];
        
        return $this->renderTheme($theme->slug, $data);
    }
    
    private function getMenuData(int $tenantId): array {
        $categories = Category::whereTenant($tenantId);
        
        return array_map(function($category) use ($tenantId) {
            $products = Product::where('category_id', $category->id);
            $visibleProducts = array_filter($products, function($p) {
                return $p->is_visible;
            });
            
            return [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
                'image' => $category->image_path,
                'sort_order' => $category->sort_order,
                'products' => array_values(array_map(function($p) {
                    return [
                        'id' => $p->id,
                        'name' => $p->name,
                        'description' => $p->description,
                        'price' => (float)$p->price,
                        'image' => $p->image_path,
                        'ingredients' => json_decode($p->ingredients ?? '[]', true),
                        'allergens' => json_decode($p->allergens ?? '[]', true),
                        'is_available' => $p->is_available,
                        'is_featured' => $p->is_featured,
                    ];
                }, $visibleProducts)),
            ];
        }, array_filter($categories, fn($c) => $c->is_visible));
    }
    
    private function renderTheme(string $slug, array $data): string {
        $path = BASE_PATH . '/resources/themes/' . $slug . '/index.html';
        
        if (!file_exists($path)) {
            return $this->renderError('قالب یافت نشد');
        }
        
        $html = file_get_contents($path);
        $json = json_encode($data, JSON_UNESCAPED_UNICODE);
        
        return str_replace(
            '</body>',
            "<script>window.__MENU_DATA__={$json};</script></body>",
            $html
        );
    }
    
    private function renderError(string $msg): string {
        return "<!DOCTYPE html><html lang='fa' dir='rtl'><head><meta charset='UTF-8'><title>خطا</title></head><body><div style='text-align:center;padding:40px'><h1>خطا</h1><p>{$msg}</p></div></body></html>";
    }
}
