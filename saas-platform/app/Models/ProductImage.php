<?php
namespace App\Models;

use App\Core\Model;

class ProductImage extends Model {
    protected string $table = 'product_images';
    protected array $fillable = [
        'tenant_id', 'product_id', 'path', 'is_primary', 'sort_order',
    ];
}
