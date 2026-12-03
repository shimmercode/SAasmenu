<?php
namespace App\Services;

use App\Models\Domain;
use App\Models\Tenant;

class DomainService {
    
    public function createSubdomain(Tenant $tenant, string $subdomain): array {
        $subdomain = strtolower(preg_replace('/[^a-z0-9-]/', '', $subdomain));
        
        if (strlen($subdomain) < 3) {
            return ['success' => false, 'message' => 'Subdomain too short'];
        }
        
        if ($this->isReserved($subdomain)) {
            return ['success' => false, 'message' => 'Subdomain reserved'];
        }
        
        $existing = Domain::where('domain', $subdomain . '.menusaas.ir');
        if (!empty($existing)) {
            return ['success' => false, 'message' => 'Subdomain already taken'];
        }
        
        $domain = Domain::create([
            'tenant_id' => $tenant->id,
            'domain' => $subdomain . '.menusaas.ir',
            'type' => 'subdomain',
            'status' => 'verified',
            'ssl_status' => 'pending',
            'verified_at' => date('Y-m-d H:i:s'),
        ]);
        
        return ['success' => true, 'domain' => $domain->toArray()];
    }
    
    public function addCustomDomain(Tenant $tenant, string $domain): array {
        $domain = strtolower(trim($domain));
        
        if (!filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
            return ['success' => false, 'message' => 'Invalid domain'];
        }
        
        $existing = Domain::where('domain', $domain);
        if (!empty($existing)) {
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
    
    public function verifyDomain(int $domainId): array {
        $domain = Domain::find($domainId);
        if (!$domain) {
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
            $domain->status = 'verified';
            $domain->verified_at = date('Y-m-d H:i:s');
            $domain->dns_records = json_encode($dnsCheck);
            $domain->save();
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
        
        foreach ($records as $record) {
            if ($record['type'] === 'CNAME' && strpos($record['target'], 'menusaas.ir') !== false) {
                return $records;
            }
            if ($record['type'] === 'A') {
                return $records;
            }
        }
        
        return null;
    }
    
    private function isReserved(string $subdomain): bool {
        $reserved = ['admin', 'api', 'www', 'mail', 'ftp', 'support', 'help', 'billing'];
        return in_array($subdomain, $reserved);
    }
    
    public function getForTenant(int $tenantId): array {
        return Domain::where('tenant_id', $tenantId);
    }
}
