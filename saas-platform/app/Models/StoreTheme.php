<?php
namespace App\Models;

use App\Core\Model;

class StoreTheme extends Model {
    protected string $table = 'store_themes';
    protected array $fillable = [
        'tenant_id', 'theme_id', 'is_active', 'custom_settings', 'activated_at',
    ];
    
    public function theme(): ?Theme {
        return Theme::find($this->theme_id);
    }
    
    public static function forTenant(int $tenantId): ?self {
        $sql = "SELECT * FROM store_themes WHERE tenant_id = :tenant_id AND is_active = TRUE LIMIT 1";
        $result = static::db()->fetch($sql, ['tenant_id' => $tenantId]);
        return $result ? static::hydrate((array) $result) : null;
    }
}
