<?php
namespace App\Models;

use App\Core\Model;

class Restaurant extends Model {
    protected string $table = 'restaurants';
    protected array $fillable = [
        'tenant_id', 'name', 'name_en', 'description', 'logo_path', 'cover_path',
        'address', 'phone', 'email', 'website', 'instagram', 'telegram', 'whatsapp',
        'working_hours', 'is_published', 'published_at',
    ];
    
    public function tenant(): ?Tenant {
        return Tenant::find($this->tenant_id);
    }
    
    public function categories(): array {
        return Category::where('tenant_id', $this->tenant_id);
    }
    
    public function products(): array {
        return Product::where('tenant_id', $this->tenant_id);
    }
    
    public function isPublished(): bool {
        return (bool) $this->is_published;
    }
}
