<?php
namespace App\Services;

use App\Models\Domain;
use App\Models\Tenant;

class DomainService {

    public function createSubdomain(Tenant $tenant, string $subdomain): array {
        $subdomain = strtolower(trim($subdomain));
        $subdomain = preg_replace('/[^a-z0-9-]/', '', $subdomain);
        $subdomain = trim((string)$subdomain, '-');

        if (strlen($subdomain) < 3 || strlen($subdomain) > 63) {
            return ['success' => false, 'message' => 'Subdomain must be between 3 and 63 characters'];
        }

        if ($this->isReserved($subdomain)) {
            return ['success' => false, 'message' => 'Subdomain reserved'];
        }

        $baseDomain = platform_domain();
        $fqdn = ($baseDomain === 'localhost' || filter_var($baseDomain, FILTER_VALIDATE_IP))
            ? $subdomain . '.localhost'
            : $subdomain . '.' . $baseDomain;

        $existingTenant = Tenant::findBySubdomain($subdomain);
        if ($existingTenant && (int)$existingTenant->id !== (int)$tenant->id) {
            return ['success' => false, 'message' => 'Subdomain already taken'];
        }

        $existingDomain = Domain::where('domain', $fqdn);
        if (!empty($existingDomain) && (int)$existingDomain[0]->tenant_id !== (int)$tenant->id) {
            return ['success' => false, 'message' => 'Subdomain already taken'];
        }

        $db = \App::getInstance()->make('db');
        $domain = $db->transaction(function () use ($tenant, $subdomain, $fqdn, $existingDomain) {
            $tenant->subdomain = $subdomain;
            $tenant->save();

            if (!empty($existingDomain)) {
                $dom = $existingDomain[0];
                $dom->status = 'verified';
                $dom->verified_at = date('Y-m-d H:i:s');
                $dom->save();
                return $dom;
            }

            return Domain::create([
                'tenant_id' => $tenant->id,
                'domain' => $fqdn,
                'type' => 'subdomain',
                'status' => 'verified',
                'ssl_status' => 'pending',
                'verified_at' => date('Y-m-d H:i:s'),
            ]);
        });

        return ['success' => true, 'domain' => $domain->toArray()];
    }

    public function addCustomDomain(Tenant $tenant, string $domain): array {
        $domain = strtolower(trim($domain));
        if (str_contains($domain, '://')) {
            $parsed = parse_url($domain, PHP_URL_HOST);
            $domain = is_string($parsed) ? strtolower($parsed) : '';
        }
        $domain = preg_replace('/:\d+$/', '', $domain);
        $domain = rtrim((string)$domain, '.');

        if ($domain === '' || !filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) || !str_contains($domain, '.')) {
            return ['success' => false, 'message' => 'Invalid domain'];
        }

        if ($domain === 'localhost' || filter_var($domain, FILTER_VALIDATE_IP)) {
            return ['success' => false, 'message' => 'Invalid domain'];
        }

        $baseDomain = platform_domain();
        if ($domain === $baseDomain || str_ends_with($domain, '.' . $baseDomain)) {
            return ['success' => false, 'message' => 'Use subdomain registration for platform domains'];
        }

        $existing = Domain::where('domain', $domain);
        if (!empty($existing)) {
            return ['success' => false, 'message' => 'Domain already registered'];
        }

        $existingTenant = Tenant::where('custom_domain', $domain);
        if (!empty($existingTenant) && (int)$existingTenant[0]->id !== (int)$tenant->id) {
            return ['success' => false, 'message' => 'Domain already registered'];
        }

        $domainRecord = Domain::create([
            'tenant_id' => $tenant->id,
            'domain' => $domain,
            'type' => 'custom',
            'status' => 'pending',
            'ssl_status' => 'pending',
        ]);

        return ['success' => true, 'domain' => $domainRecord->toArray()];
    }

    public function verifyDomain(int $domainId, ?int $tenantId = null): array {
        $domain = Domain::find($domainId);
        if (!$domain || ($tenantId !== null && (int)$domain->tenant_id !== $tenantId)) {
            return ['success' => false, 'message' => 'Not found'];
        }

        if ($domain->type === 'subdomain') {
            $domain->status = 'verified';
            $domain->verified_at = date('Y-m-d H:i:s');
            $domain->save();
            return ['success' => true, 'verified' => true];
        }

        $dnsCheck = $this->checkDns($domain->domain);

        if ($dnsCheck) {
            $db = \App::getInstance()->make('db');
            $db->transaction(function () use ($domain, $dnsCheck) {
                $domain->status = 'verified';
                $domain->verified_at = date('Y-m-d H:i:s');
                $domain->dns_records = json_encode($dnsCheck, JSON_UNESCAPED_UNICODE);
                $domain->save();

                $tenant = Tenant::find($domain->tenant_id);
                if ($tenant) {
                    $tenant->custom_domain = $domain->domain;
                    $tenant->save();
                }
            });
            return ['success' => true, 'verified' => true];
        }

        $domain->status = 'failed';
        $domain->save();
        return ['success' => false, 'message' => 'DNS verification failed'];
    }

    private function checkDns(string $domain): ?array {
        $records = @dns_get_record($domain, DNS_CNAME | DNS_A);

        if (!$records) {
            return null;
        }

        $baseDomain = platform_domain();
        foreach ($records as $record) {
            if (($record['type'] ?? '') === 'CNAME' && isset($record['target']) && str_contains(strtolower($record['target']), $baseDomain)) {
                return $records;
            }
            if (($record['type'] ?? '') === 'A') {
                return $records;
            }
        }

        return null;
    }

    private function isReserved(string $subdomain): bool {
        $reserved = ['admin', 'api', 'www', 'mail', 'ftp', 'support', 'help', 'billing', 'platform', 'app', 'static', 'assets'];
        return in_array($subdomain, $reserved, true);
    }

    public function getForTenant(int $tenantId): array {
        return Domain::where('tenant_id', $tenantId);
    }
}
