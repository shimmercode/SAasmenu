#!/usr/bin/env php
<?php
/**
 * Safe Isolated Staging Verification Suite (MySQL 8.0 / MariaDB)
 *
 * SAFETY GUARANTEES:
 * 1. NEVER alters, migrates, drops, or queries customer tables inside the configured DB_NAME!
 * 2. Requires ALLOW_STAGING_VERIFY=1 AND creates strictly isolated ephemeral databases
 *    matching `^__saasmenu_ephemeral_verify_[0-9]{14}_[a-f0-9]{6}_[abc]$`.
 * 3. Stamps each ephemeral DB with an internal `__ephemeral_owner` table holding a
 *    per-run cryptographic `run_token` + PID. Before DROP DATABASE, cleanup verifies:
 *      (a) exact membership in $createdDatabases,
 *      (b) exact prefix + runTag regex,
 *      (c) name !== configured DB_NAME,
 *      (d) live DB query proving `run_token` matches this exact execution.
 *    If ownership cannot be proven, DROP DATABASE is refused.
 * 4. If CREATE DATABASE privilege is unavailable, exits cleanly with zero DB mutations
 *    and prints manual empty-schema setup instructions.
 * 5. Redacts host, port, username, password, and DB_NAME from all logs/outputs.
 */

require __DIR__ . '/../bootstrap/app.php';

use App\Services\Migration\MigrationRunner;
use App\Services\Migration\SqlStatementSplitter;

if (getenv('ALLOW_STAGING_VERIFY') !== '1') {
    fwrite(STDERR, "Refusing to run without ALLOW_STAGING_VERIFY=1.\n");
    exit(1);
}

$config = require CONFIG_PATH . '/app.php';
$dbCfg = $config['database'];
$configuredDb = (string)($dbCfg['database'] ?? '');

$redact = function (string $msg) use ($dbCfg): string {
    foreach (['password', 'username', 'host', 'database', 'port'] as $k) {
        $v = (string)($dbCfg[$k] ?? '');
        if ($v !== '' && strlen($v) > 2) {
            $msg = str_replace($v, '[REDACTED]', $msg);
        }
    }
    $msg = (string)preg_replace('/(password|pwd|pass|user|host|dbname)=([^\s;]+)/i', '$1=[REDACTED]', $msg);
    return $msg;
};

$serverDsn = sprintf('%s:host=%s;port=%s;charset=%s', $dbCfg['driver'], $dbCfg['host'], $dbCfg['port'], $dbCfg['charset']);
try {
    $serverPdo = new PDO($serverDsn, $dbCfg['username'], $dbCfg['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (\Throwable $e) {
    fwrite(STDERR, 'Server connection error: ' . $redact($e->getMessage()) . "\n");
    exit(1);
}

$version = $serverPdo->query('SELECT VERSION()')->fetchColumn();
echo "Connected Staging Engine: {$version}\n";
echo "Configured primary database is isolated and will NOT be touched.\n";

$runTag = date('YmdHis') . '_' . bin2hex(random_bytes(3));
$runToken = bin2hex(random_bytes(16));
$ephemeralRegex = '/^__saasmenu_ephemeral_verify_' . preg_quote($runTag, '/') . '_[abc]$/';
$ephemeralNames = [
    'a' => "__saasmenu_ephemeral_verify_{$runTag}_a",
    'b' => "__saasmenu_ephemeral_verify_{$runTag}_b",
    'c' => "__saasmenu_ephemeral_verify_{$runTag}_c",
];
$createdDatabases = [];

$cleanup = function () use ($serverPdo, &$createdDatabases, $ephemeralRegex, $configuredDb, $runToken, $redact): void {
    foreach ($createdDatabases as $dbName) {
        if ($dbName === '' || $dbName === $configuredDb) {
            fwrite(STDERR, "[CLEANUP REFUSED] Name collides with configured DB.\n");
            continue;
        }
        if (!preg_match($ephemeralRegex, $dbName)) {
            fwrite(STDERR, "[CLEANUP REFUSED] Name `{$dbName}` failed strict ephemeral prefix/runTag check.\n");
            continue;
        }
        try {
            $ownerStmt = $serverPdo->query("SELECT run_token FROM `{$dbName}`.__ephemeral_owner LIMIT 1");
            $foundToken = $ownerStmt ? (string)$ownerStmt->fetchColumn() : '';
            if (!hash_equals($runToken, $foundToken)) {
                fwrite(STDERR, "[CLEANUP REFUSED] Ownership token mismatch for `{$dbName}`.\n");
                continue;
            }
            $serverPdo->exec("DROP DATABASE `{$dbName}`");
            echo "[CLEANUP] Verified ownership and dropped ephemeral DB `{$dbName}`\n";
        } catch (\Throwable $e) {
            fwrite(STDERR, "[CLEANUP SKIPPED] Could not prove ownership or drop `{$dbName}`: " . $redact($e->getMessage()) . "\n");
        }
    }
};
register_shutdown_function($cleanup);

foreach ($ephemeralNames as $slot => $ephemeralDb) {
    try {
        $serverPdo->exec("CREATE DATABASE `{$ephemeralDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $serverPdo->exec(
            "CREATE TABLE `{$ephemeralDb}`.__ephemeral_owner (
                run_token CHAR(32) NOT NULL PRIMARY KEY,
                pid INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB"
        );
        $ownInsert = $serverPdo->prepare("INSERT INTO `{$ephemeralDb}`.__ephemeral_owner (run_token, pid) VALUES (:tok, :pid)");
        $ownInsert->execute([':tok' => $runToken, ':pid' => getmypid() ?: 0]);
        $createdDatabases[] = $ephemeralDb;
    } catch (\Throwable $e) {
        fwrite(STDERR, "\nSAFETY STOP: Missing CREATE DATABASE privilege or setup failed (" . $redact($e->getMessage()) . ").\n");
        fwrite(STDERR, "No existing database was altered.\n");
        fwrite(STDERR, "Manual setup steps for restricted environments:\n");
        fwrite(STDERR, "  1. Ask your DBA / cPanel panel to create 3 empty test schemas:\n");
        fwrite(STDERR, "       CREATE DATABASE saasmenu_verify_a CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n");
        fwrite(STDERR, "       CREATE DATABASE saasmenu_verify_b CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n");
        fwrite(STDERR, "       CREATE DATABASE saasmenu_verify_c CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n");
        fwrite(STDERR, "  2. Grant a dedicated staging-verify DB user ALL PRIVILEGES ONLY on those 3 schemas.\n");
        exit(1);
    }
}

function connectDb(array $dbCfg, string $dbName): PDO {
    $dsn = sprintf('%s:host=%s;port=%s;dbname=%s;charset=%s', $dbCfg['driver'], $dbCfg['host'], $dbCfg['port'], $dbName, $dbCfg['charset']);
    return new PDO($dsn, $dbCfg['username'], $dbCfg['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function assertTrue(bool $cond, string $label): void {
    echo ($cond ? '[PASS] ' : '[FAIL] ') . $label . "\n";
    if (!$cond) {
        exit(1);
    }
}

$migDir = BASE_PATH . '/database/migrations';

// === SCENARIO A: Empty Ephemeral DB ===
echo "\n--- Scenario A: Empty Ephemeral DB ({$ephemeralNames['a']}) ---\n";
$pdoA = connectDb($dbCfg, $ephemeralNames['a']);
$runnerA = new MigrationRunner($pdoA, $migDir, array_merge($dbCfg, ['database' => $ephemeralNames['a']]));
$resA1 = $runnerA->run();
assertTrue($resA1['exit_code'] === 0, 'A1: Initial migration run exited 0');
$ledgerCount = (int)$pdoA->query("SELECT COUNT(*) FROM schema_migrations WHERE status = 'completed'")->fetchColumn();
assertTrue($ledgerCount === 17, "A2: 17 migrations marked completed (got {$ledgerCount})");
$plat = $pdoA->query("SELECT id, status FROM tenants WHERE subdomain = 'platform'")->fetch();
assertTrue($plat && $plat->status === 'active', 'A3: Active platform tenant created');
$admin = $pdoA->query("SELECT id, tenant_id, role FROM users WHERE email = 'admin@platform.com'")->fetch();
assertTrue($admin && (int)$admin->tenant_id === (int)$plat->id && $admin->role === 'super-admin', 'A4: Super Admin linked to platform tenant');
$themeCnt = (int)$pdoA->query('SELECT COUNT(*) FROM themes')->fetchColumn();
assertTrue($themeCnt === 16, "A5: 16 themes registered (got {$themeCnt})");
$planCnt = (int)$pdoA->query('SELECT COUNT(*) FROM plans')->fetchColumn();
assertTrue($planCnt === 3, "A6: 3 plans registered (got {$planCnt})");
$hasNut = (int)$pdoA->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'nutrition_info'")->fetchColumn();
assertTrue($hasNut === 1, 'A7: products.nutrition_info column present');
$resA2 = $runnerA->run();
assertTrue($resA2['exit_code'] === 0 && count(array_filter($resA2['results'], fn($r) => $r['status'] === 'skipped')) === 17, 'A8: Second run skipped all 17 completed migrations');

// === SCENARIO B: Pre-populated Ephemeral DB (platform id=7, custom plan, pre-016) ===
echo "\n--- Scenario B: Pre-populated Ephemeral DB ({$ephemeralNames['b']}) ---\n";
$pdoB = connectDb($dbCfg, $ephemeralNames['b']);
$files = glob($migDir . '/*.sql');
sort($files, SORT_NATURAL | SORT_FLAG_CASE);
foreach ($files as $f) {
    if (preg_match('/^0(16|17)_/', basename($f))) continue;
    foreach (SqlStatementSplitter::split(file_get_contents($f)) as $s) {
        $pdoB->exec($s);
    }
}
$pdoB->exec('SET FOREIGN_KEY_CHECKS = 0');
$pdoB->exec("UPDATE tenants SET id = 7 WHERE subdomain = 'platform'");
$pdoB->exec("UPDATE users SET tenant_id = 7 WHERE email = 'admin@platform.com'");
$pdoB->exec('SET FOREIGN_KEY_CHECKS = 1');
$pdoB->exec("UPDATE plans SET price_monthly = 444000 WHERE slug = 'pro'");
$pdoB->exec("DELETE FROM themes WHERE slug IN ('theme-14','theme-15','theme-16')");

$runnerB = new MigrationRunner($pdoB, $migDir, array_merge($dbCfg, ['database' => $ephemeralNames['b']]));
$resB_base = $runnerB->run(['baseline' => true]);
assertTrue($resB_base['exit_code'] === 0, 'B1: Baseline accepted on valid pre-016 DB with platform id=7');
$resB_upg = $runnerB->run();
assertTrue($resB_upg['exit_code'] === 0, 'B2: Pending 016 and 017 applied cleanly after baseline');
$proPrice = (float)$pdoB->query("SELECT price_monthly FROM plans WHERE slug = 'pro'")->fetchColumn();
assertTrue((int)$proPrice === 444000, 'B3: Custom plan price preserved without overwrite');

// === SCENARIO C: Error Detection, Strictness & Advisory Lock ===
echo "\n--- Scenario C: Error Detection, Strictness & Lock ({$ephemeralNames['c']}) ---\n";
$pdoC = connectDb($dbCfg, $ephemeralNames['c']);
$runnerC = new MigrationRunner($pdoC, $migDir, array_merge($dbCfg, ['database' => $ephemeralNames['c']]));
assertTrue($runnerC->run()['exit_code'] === 0, 'C0: Setup ephemeral DB C');

$pdoC2 = connectDb($dbCfg, $ephemeralNames['c']);
$lockName = 'saasmenu_migrate_' . substr(hash('sha256', $ephemeralNames['c']), 0, 24);
$pdoC2->query("SELECT GET_LOCK('{$lockName}', 1)");
$resLock = $runnerC->run();
assertTrue($resLock['exit_code'] !== 0, 'C1: Concurrent migration blocked by GET_LOCK');
$pdoC2->query("SELECT RELEASE_LOCK('{$lockName}')");

$strictChecks = [
    'FK 1452' => "INSERT INTO products (tenant_id, category_id, name, price) VALUES (999999, 999999, 'bad', 10.00)",
    'Invalid JSON' => "INSERT INTO plans (name, slug, price_monthly, price_yearly, features, limits) VALUES ('bad', 'bad-json', 0, 0, '{not-json', '{}')",
    'Out-of-range DECIMAL' => "INSERT INTO plans (name, slug, price_monthly, price_yearly, features, limits) VALUES ('big', 'big-dec', 999999999999.99, 0, '[]', '{}')",
    'String overflow' => "INSERT INTO tenants (subdomain, status) VALUES ('" . str_repeat('a', 100) . "', 'active')",
    'NOT NULL violation' => "INSERT INTO tenants (subdomain, status) VALUES (NULL, 'active')",
];
foreach ($strictChecks as $label => $badSql) {
    $threw = false;
    try {
        $pdoC->exec($badSql);
    } catch (PDOException $e) {
        $threw = true;
    }
    assertTrue($threw, "C2 ({$label}): Rejected with exception");
}

echo "\nIsolated staging verification completed cleanly (configured primary DB untouched).\n";
