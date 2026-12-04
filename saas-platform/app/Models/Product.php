<?php
namespace App\Models;

use App\Core\Model;

class Product extends Model {
    protected string $table = 'products';
    protected array $fillable = [
        'tenant_id', 'category_id', 'name', 'description', 'price', 'image_path',
        'ingredients', 'allergens', 'nutrition_info', 'sort_order', 'is_visible', 'is_available', 'is_featured',
    ];
    
    public function category(): ?Category {
        return Category::find($this->category_id);
    }
    
    public function images(): array {
        return ProductImage::where('product_id', $this->id);
    }
    
    public static function whereTenant(int $tenantId, ?int $categoryId = null): array {
        $sql = "SELECT * FROM products WHERE tenant_id = :tenant_id";
        $params = ['tenant_id' => $tenantId];
        
        if ($categoryId) {
            $sql .= " AND category_id = :category_id";
            $params['category_id'] = $categoryId;
        }
        
        $sql .= " ORDER BY sort_order";
        $results = static::db()->fetchAll($sql, $params);
        
        return array_map(function($row) {
            return static::hydrate((array) $row);
        }, $results);
    }
}
