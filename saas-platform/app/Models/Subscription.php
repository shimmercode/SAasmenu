<?php
namespace App\Models;

use App\Core\Model;

class Subscription extends Model {
    protected string $table = 'subscriptions';
    protected array $fillable = [
        'tenant_id', 'plan_id', 'status', 'billing_cycle', 'started_at',
        'expires_at', 'cancelled_at', 'trial_ends_at',
    ];
    
    public function plan(): ?Plan {
        return Plan::find($this->plan_id);
    }
    
    public function tenant(): ?Tenant {
        return Tenant::find($this->tenant_id);
    }
    
    public function isActive(): bool {
        return $this->status === 'active' && $this->expires_at > date('Y-m-d H:i:s');
    }
    
    public function isExpired(): bool {
        return $this->expires_at < date('Y-m-d H:i:s');
    }
}
