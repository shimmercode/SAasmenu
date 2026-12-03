<?php
namespace App\Models;

use App\Core\Model;

class Theme extends Model {
    protected string $table = 'themes';
    protected array $fillable = [
        'slug', 'name', 'description', 'version', 'preview_image', 'is_active', 'is_premium',
    ];
    
    public static function active(): array {
        return static::where('is_active', true);
    }
    
    public static function findBySlug(string $slug): ?self {
        $themes = static::where('slug', $slug);
        return $themes[0] ?? null;
    }
}
