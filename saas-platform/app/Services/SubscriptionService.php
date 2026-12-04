<?php
namespace App\Services;

use App\Models\Subscription;
use App\Models\Plan;
use App\Models\Tenant;

class SubscriptionService {

    public function create(int $tenantId, int $planId, string $billingCycle = 'monthly'): Subscription {
        if (!in_array($billingCycle, ['monthly', 'yearly'], true)) {
            throw new \InvalidArgumentException('Invalid billing cycle');
        }

        $plan = Plan::find($planId);
        if (!$plan || !(bool)$plan->is_active) {
            throw new \InvalidArgumentException('Plan not found or inactive');
        }

        $existing = Subscription::where('tenant_id', $tenantId);
        foreach ($existing as $sub) {
            if (in_array($sub->status, ['pending', 'active'], true)) {
                throw new \Exception('Tenant already has an active or pending subscription');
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
        if (!$plan) {
            return ['success' => false, 'message' => 'Plan not found'];
        }

        $duration = $sub->billing_cycle === 'monthly' ? 30 : 365;
        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$duration} days"));

        $db = \App::getInstance()->make('db');
        $db->transaction(function () use ($sub, $expiresAt) {
            $sub->status = 'active';
            $sub->started_at = date('Y-m-d H:i:s');
            $sub->expires_at = $expiresAt;
            $sub->save();

            $tenant = Tenant::find($sub->tenant_id);
            if ($tenant && $tenant->status !== 'suspended') {
                $tenant->status = 'active';
                $tenant->save();
            }
        });

        return ['success' => true, 'expires_at' => $expiresAt];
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

        $db = \App::getInstance()->make('db');
        $db->transaction(function () use ($sub) {
            $sub->status = 'suspended';
            $sub->save();

            $tenant = Tenant::find($sub->tenant_id);
            if ($tenant) {
                $tenant->status = 'suspended';
                $tenant->save();
            }
        });

        return ['success' => true];
    }

    public function renew(int $subscriptionId): array {
        $sub = Subscription::find($subscriptionId);
        if (!$sub) {
            return ['success' => false, 'message' => 'Not found'];
        }

        $duration = $sub->billing_cycle === 'monthly' ? 30 : 365;

        $baseDate = ($sub->expires_at && $sub->expires_at > date('Y-m-d H:i:s'))
            ? $sub->expires_at
            : date('Y-m-d H:i:s');

        $newExpires = date('Y-m-d H:i:s', strtotime($baseDate . " +{$duration} days"));

        $db = \App::getInstance()->make('db');
        $db->transaction(function () use ($sub, $newExpires) {
            $sub->status = 'active';
            $sub->expires_at = $newExpires;
            $sub->save();

            $tenant = Tenant::find($sub->tenant_id);
            if ($tenant) {
                $tenant->status = 'active';
                $tenant->save();
            }
        });

        return ['success' => true, 'expires_at' => $newExpires];
    }

    public function upgrade(int $subscriptionId, int $newPlanId): array {
        $sub = Subscription::find($subscriptionId);
        if (!$sub) {
            return ['success' => false, 'message' => 'Not found'];
        }

        $plan = Plan::find($newPlanId);
        if (!$plan || !(bool)$plan->is_active) {
            return ['success' => false, 'message' => 'Plan not found or inactive'];
        }

        $sub->plan_id = $newPlanId;
        $sub->save();

        return ['success' => true, 'plan_id' => $newPlanId];
    }

    public function checkExpired(): int {
        $db = \App::getInstance()->make('db');
        $now = date('Y-m-d H:i:s');

        $sql = "UPDATE subscriptions SET status = 'expired' WHERE status = 'active' AND expires_at IS NOT NULL AND expires_at < :now";
        $stmt = $db->query($sql, ['now' => $now]);
        $expired = $stmt->rowCount();

        if ($expired > 0) {
            $sql2 = "UPDATE tenants SET status = 'suspended'
                     WHERE status = 'active'
                       AND id IN (SELECT tenant_id FROM subscriptions WHERE status = 'expired')
                       AND id NOT IN (SELECT tenant_id FROM subscriptions WHERE status = 'active')";
            $db->query($sql2);
        }

        return $expired;
    }

    private function getActiveSubscription(int $tenantId): ?Subscription {
        $tenant = Tenant::find($tenantId);
        if (!$tenant) {
            return null;
        }
        $sub = $tenant->subscription();
        if (!$sub || !$sub->isActive()) {
            return null;
        }
        return $sub;
    }

    public function hasFeature(int $tenantId, string $feature): bool {
        $sub = $this->getActiveSubscription($tenantId);
        if (!$sub) {
            return false;
        }

        $plan = Plan::find($sub->plan_id);
        if (!$plan) {
            return false;
        }
        $features = json_decode((string)($plan->features ?? '[]'), true);

        return is_array($features) && in_array($feature, $features, true);
    }

    public function getLimit(int $tenantId, string $limit): int {
        $sub = $this->getActiveSubscription($tenantId);
        if (!$sub) {
            return 0;
        }

        $plan = Plan::find($sub->plan_id);
        if (!$plan) {
            return 0;
        }
        $limits = json_decode((string)($plan->limits ?? '{}'), true);

        return is_array($limits) ? (int)($limits[$limit] ?? 0) : 0;
    }

    public function checkLimit(int $tenantId, string $resource): bool {
        $sub = $this->getActiveSubscription($tenantId);
        if (!$sub) {
            return true;
        }

        $limit = $this->getLimit($tenantId, $resource);
        if ($limit < 0) {
            return true;
        }

        $count = 0;
        $db = \App::getInstance()->make('db');

        switch ($resource) {
            case 'categories':
                $result = $db->fetch("SELECT COUNT(*) as c FROM categories WHERE tenant_id = :tid", ['tid' => $tenantId]);
                $count = (int)($result->c ?? 0);
                break;
            case 'products':
                $result = $db->fetch("SELECT COUNT(*) as c FROM products WHERE tenant_id = :tid", ['tid' => $tenantId]);
                $count = (int)($result->c ?? 0);
                break;
        }

        return $count < $limit;
    }
}
