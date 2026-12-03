#!/usr/bin/env php
<?php
/**
 * Database Migration CLI Tool
 * Usage:
 *   php scripts/migrate.php             Run pending migrations
 *   php scripts/migrate.php --status    Inspect ledger status
 *   php scripts/migrate.php --inspect   Inspect failed/running migrations in detail
 *   php scripts/migrate.php --dry-run   Validate files and ledger without executing
 *   php scripts/migrate.php --baseline  Validate and record pre-existing DB baseline
 */

require __DIR__ . '/../bootstrap/app.php';

use App\Services\Migration\MigrationRunner;

$args = array_slice($argv ?? [], 1);
$options = [
    'status' => in_array('--status', $args, true),
    'inspect' => in_array('--inspect', $args, true),
    'baseline' => in_array('--baseline', $args, true),
    'dry_run' => in_array('--dry-run', $args, true),
];

echo "=== Digital Menu SaaS — Safe Migration Runner ===\n";

$config = require CONFIG_PATH . '/app.php';
$dbConfig = $config['database'] ?? [];

try {
    $db = new \App\Core\Database($dbConfig);
    $runner = new MigrationRunner($db->getConnection(), BASE_PATH . '/database/migrations', $dbConfig);
    $outcome = $runner->run($options);

    foreach ($outcome['results'] as $row) {
        printf(" - %-42s [%-17s] %s\n", $row['migration'], strtoupper($row['status']), $row['detail']);
    }

    echo "\n" . $outcome['message'] . "\n";
    exit($outcome['exit_code']);
} catch (\Throwable $e) {
    $msg = $e->getMessage();
    foreach (['password', 'username', 'host'] as $k) {
        $val = (string)($dbConfig[$k] ?? '');
        if ($val !== '' && strlen($val) > 2) {
            $msg = str_replace($val, '[REDACTED]', $msg);
        }
    }
    fwrite(STDERR, "Migration runner fatal error: {$msg}\n");
    exit(1);
}
