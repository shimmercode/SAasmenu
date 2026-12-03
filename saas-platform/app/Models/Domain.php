<?php
namespace App\Models;

use App\Core\Model;

class Domain extends Model {
    protected string $table = 'domains';
    protected array $fillable = [
        'tenant_id', 'domain', 'type', 'status', 'ssl_status', 'dns_records', 'verified_at',
    ];
    
    public function isVerified(): bool {
        return $this->status === 'verified';
    }
}
