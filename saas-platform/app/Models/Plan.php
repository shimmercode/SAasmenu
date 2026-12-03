<?php
namespace App\Models;

use App\Core\Model;

class Plan extends Model {
    protected string $table = 'plans';
    protected array $fillable = [
        'name', 'slug', 'description', 'price_monthly', 'price_yearly',
        'features', 'limits', 'is_active', 'is_popular', 'sort_order',
    ];
    
    public static function active(): array {
        return static::where('is_active', true);
    }
}
