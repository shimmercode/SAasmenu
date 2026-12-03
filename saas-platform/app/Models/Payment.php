<?php
namespace App\Models;

use App\Core\Model;

class Payment extends Model {
    protected string $table = 'payments';
    protected array $fillable = [
        'tenant_id', 'subscription_id', 'amount', 'currency', 'status',
        'gateway', 'gateway_transaction_id', 'reference_id', 'description',
        'metadata', 'paid_at', 'failed_at',
    ];
}
