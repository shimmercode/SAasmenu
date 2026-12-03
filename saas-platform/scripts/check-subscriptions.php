#!/usr/bin/env php
<?php
/**
 * Check Subscription Expiry
 * Run: php scripts/check-subscriptions.php
 * Add to cron: 0 * * * * /path/to/php /path/to/scripts/check-subscriptions.php
 */

require __DIR__ . '/../bootstrap/app.php';

echo "Checking subscription expiry...\n";

$db = app('db');
$now = date('Y-m-d H:i:s');

// Expire subscriptions
$sql = "UPDATE subscriptions SET status = 'expired' WHERE status = 'active' AND expires_at < :now";
$count = $db->update('subscriptions', ['status' => 'expired'], "status = 'active' AND expires_at < :now", ['now' => $now]);

echo "Expired {$count} subscriptions\n";

// Suspend tenants with expired subscriptions
$sql = "UPDATE tenants t 
        INNER JOIN subscriptions s ON t.id = s.tenant_id 
        SET t.status = 'suspended' 
        WHERE s.status = 'expired' AND t.status = 'active'";
$db->query($sql);

echo "Suspended tenants with expired subscriptions\n";
echo "Done!\n";
