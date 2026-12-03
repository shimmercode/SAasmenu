<?php
namespace App\Models;

use App\Core\Model;

class Tenant extends Model {
    protected string $table = 'tenants';
    protected array $fillable = [
        'subdomain',
        'custom_domain',
        'status',
        'settings',
    ];
    
    public function user(): ?User {
        return User::where('tenant_id', $this->id)[0] ?? null;
    }
    
    public function restaurant(): ?Restaurant {
        $restaurants = Restaurant::where('tenant_id', $this->id);
        return $restaurants[0] ?? null;
    }
    
    public function subscription(): ?Subscription {
        $subscriptions = Subscription::where('tenant_id', $this->id);
        return $subscriptions[0] ?? null;
    }
    
    public function isActive(): bool {
        return $this->status === 'active';
    }
    
    public function isSuspended(): bool {
        return $this->status === 'suspended';
    }
    
    public function hasActiveSubscription(): bool {
        $sub = $this->subscription();
        return $sub && $sub->status === 'active' && $sub->expires_at > date('Y-m-d H:i:s');
    }
    
    public static function findBySubdomain(string $subdomain): ?self {
        $tenants = static::where('subdomain', $subdomain);
        return $tenants[0] ?? null;
    }
    
    public static function findByDomain(string $domain): ?self {
        $tenants = static::where('custom_domain', $domain);
        return $tenants[0] ?? null;
    }
}
