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
        $sql = "SELECT * FROM subscriptions WHERE tenant_id = :tenant_id ORDER BY (status = 'active') DESC, id DESC LIMIT 1";
        $row = static::db()->fetch($sql, ['tenant_id' => $this->id]);
        return $row ? Subscription::hydrate((array)$row) : null;
    }

    public function isActive(): bool {
        return $this->status === 'active';
    }

    public function isSuspended(): bool {
        return $this->status === 'suspended';
    }

    public function hasActiveSubscription(): bool {
        $sql = "SELECT * FROM subscriptions WHERE tenant_id = :tenant_id AND status = 'active' AND (expires_at IS NULL OR expires_at > :now) ORDER BY id DESC LIMIT 1";
        $row = static::db()->fetch($sql, [
            'tenant_id' => $this->id,
            'now' => date('Y-m-d H:i:s'),
        ]);
        return (bool)$row;
    }

    public static function findBySubdomain(string $subdomain): ?self {
        $subdomain = strtolower(trim($subdomain));
        if ($subdomain === '') {
            return null;
        }
        $tenants = static::where('subdomain', $subdomain);
        return $tenants[0] ?? null;
    }

    public static function findByDomain(string $domain): ?self {
        $domain = strtolower(preg_replace('/:\d+$/', '', trim($domain)));
        if ($domain === '') {
            return null;
        }
        $tenants = static::where('custom_domain', $domain);
        if (!empty($tenants[0])) {
            return $tenants[0];
        }
        $sql = "SELECT t.* FROM tenants t INNER JOIN domains d ON d.tenant_id = t.id WHERE d.domain = :domain AND d.status = 'verified' LIMIT 1";
        $row = static::db()->fetch($sql, ['domain' => $domain]);
        return $row ? static::hydrate((array)$row) : null;
    }

    public static function resolveByHost(string $host): ?self {
        $host = strtolower(preg_replace('/:\d+$/', '', trim($host)));
        if ($host === '') {
            return null;
        }

        // 1. Check custom domain match (or exact domain match)
        $byCustom = static::findByDomain($host);
        if ($byCustom) {
            return $byCustom;
        }

        // 2. Check subdomain against configured platform domain
        $platformDomain = function_exists('platform_domain') ? platform_domain() : 'localhost';
        if ($host === $platformDomain || $host === 'www.' . $platformDomain || $host === 'localhost' || filter_var($host, FILTER_VALIDATE_IP)) {
            return null;
        }

        $suffix = '.' . $platformDomain;
        if (str_ends_with($host, $suffix)) {
            $sub = substr($host, 0, -strlen($suffix));
            if ($sub !== '' && !str_contains($sub, '.') && !in_array($sub, ['www', 'api', 'admin', 'platform'], true)) {
                return static::findBySubdomain($sub);
            }
        } else {
            // Fallback single-label subdomain lookup (e.g. mycafe.localhost or custom staging host)
            $parts = explode('.', $host);
            if (count($parts) >= 2) {
                $sub = $parts[0];
                if ($sub !== '' && !in_array($sub, ['www', 'api', 'admin', 'platform'], true)) {
                    return static::findBySubdomain($sub);
                }
            }
        }

        return null;
    }
}
