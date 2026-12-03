<?php
namespace App\Models;

use App\Core\Model;

class Category extends Model {
    protected string $table = 'categories';
    protected array $fillable = [
        'tenant_id', 'name', 'description', 'image_path', 'sort_order', 'is_visible',
    ];
    
    public function products(): array {
        return Product::where('category_id', $this->id);
    }
    
    public static function whereTenant(int $tenantId, string $orderBy = 'sort_order'): array {
        $sql = "SELECT * FROM categories WHERE tenant_id = :tenant_id ORDER BY {$orderBy}";
        $results = static::db()->fetchAll($sql, ['tenant_id' => $tenantId]);
        return array_map(function($row) {
            return static::hydrate((array) $row);
        }, $results);
    }
}
