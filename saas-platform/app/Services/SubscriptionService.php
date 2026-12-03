<?php
namespace App\Services;

use App\Models\Subscription;
use App\Models\Plan;
use App\Models\Tenant;

class SubscriptionService {
    
    public function create(int $tenantId, int $planId, string $billingCycle = 'monthly'): Subscription {
        $existing = Subscription::where('tenant_id', $tenantId);
        foreach ($existing as $sub) {
            if (in_array($sub->status, ['pending', 'active'])) {
                throw new \Exception('Tenant already has an active subscription');
            }
        }
        
        return Subscription::create([
            'tenant_id' => $tenantId,
            'plan_id' => $planId,
            'status' => 'pending',
            'billing_cycle' => $billingCycle,
        ]);
    }
    
    public function activate(int $subscriptionId): array {
        $sub = Subscription::find($subscriptionId);
        if (!$sub) {
            return ['success' => false, 'message' => 'Not found'];
        }
        
        $plan = Plan::find($sub->plan_id);
        $duration = $sub->billing_cycle === 'monthly' ? 30 : 365;
        
        $sub->status = 'active';
        $sub->started_at = date('Y-m-d H:i:s');
        $sub->expires_at = date('Y-m-d H:i:s', strtotime("+{$duration} days"));
        $sub->save();
        
        $tenant = Tenant::find($sub->tenant_id);
        if ($tenant) {
            $tenant->status = 'active';
            $tenant->save();
        }
        
        return ['success' => true, 'expires_at' => $sub->expires_at];
    }
    
    public function cancel(int $subscriptionId): array {
        $sub = Subscription::find($subscriptionId);
        if (!$sub) {
            return ['success' => false, 'message' => 'Not found'];
        }
        
        $sub->status = 'cancelled';
        $sub->cancelled_at = date('Y-m-d H:i:s');
        $sub->save();
        
        return ['success' => true];
    }
    
    public function suspend(int $subscriptionId): array {
        $sub = Subscription::find($subscriptionId);
        if (!$sub) {
            return ['success' => false, 'message' => 'Not found'];
        }
        
        $sub->status = 'suspended';
        $sub->save();
        
        $tenant = Tenant::find($sub->tenant_id);
        if ($tenant) {
            $tenant->status = 'suspended';
            $tenant->save();
        }
        
        return ['success' => true];
    }
    
    public function renew(int $subscriptionId): array {
        $sub = Subscription::find($subscriptionId);
        if (!$sub) {
            return ['success' => false, 'message' => 'Not found'];
        }
        
        $plan = Plan::find($sub->plan_id);
        $duration = $sub->billing_cycle === 'monthly' ? 30 : 365;
        
        $baseDate = $sub->expires_at > date('Y-m-d H:i:s') 
            ? $sub->expires_at 
            : date('Y-m-d H:i:s');
        
        $sub->status = 'active';
        $sub->expires_at = date('Y-m-d H:i:s', strtotime($baseDate . " +{$duration} days"));
        $sub->save();
        
        return ['success' => true, 'expires_at' => $sub->expires_at];
    }
    
    public function upgrade(int $subscriptionId, int $newPlanId): array {
        $sub = Subscription::find($subscriptionId);
        if (!$sub) {
            return ['success' => false, 'message' => 'Not found'];
        }
        
        $sub->plan_id = $newPlanId;
        $sub->save();
        
        return ['success' => true, 'plan_id' => $newPlanId];
    }
    
    public function checkExpired(): int {
        $sql = "UPDATE subscriptions SET status = 'expired' WHERE status = 'active' AND expires_at < ?";
        $db = \App::getInstance()->make('db');
        $stmt = $db->query($sql, [date('Y-m-d H:i:s')]);
        
        $expired = $stmt->rowCount();
        
        if ($expired > 0) {
            $sql2 = "UPDATE tenants t INNER JOIN subscriptions s ON t.id = s.tenant_id SET t.status = 'suspended' WHERE s.status = 'expired' AND t.status = 'active'";
            $db->query($sql2);
        }
        
        return $expired;
    }
    
    public function hasFeature(int $tenantId, string $feature): bool {
        $sub = Subscription::where('tenant_id', $tenantId)[0] ?? null;
        if (!$sub || $sub->status !== 'active') return false;
        
        $plan = Plan::find($sub->plan_id);
        $features = json_decode($plan->features, true);
        
        return in_array($feature, $features);
    }
    
    public function getLimit(int $tenantId, string $limit): int {
        $sub = Subscription::where('tenant_id', $tenantId)[0] ?? null;
        if (!$sub || $sub->status !== 'active') return 0;
        
        $plan = Plan::find($sub->plan_id);
        $limits = json_decode($plan->limits, true);
        
        return $limits[$limit] ?? 0;
    }
    
    public function checkLimit(int $tenantId, string $resource): bool {
        $limit = $this->getLimit($tenantId, $resource);
        if ($limit < 0) return true;
        
        $count = 0;
        $db = \App::getInstance()->make('db');
        
        switch ($resource) {
            case 'categories':
                $result = $db->fetch("SELECT COUNT(*) as c FROM categories WHERE tenant_id = ?", [$tenantId]);
                $count = $result->c ?? 0;
                break;
            case 'products':
                $result = $db->fetch("SELECT COUNT(*) as c FROM products WHERE tenant_id = ?", [$tenantId]);
                $count = $result->c ?? 0;
                break;
        }
        
        return $count < $limit;
    }
}
