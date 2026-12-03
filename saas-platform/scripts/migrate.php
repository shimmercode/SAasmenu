#!/usr/bin/env php
<?php
/**
 * Database Migration Script
 * Run: php scripts/migrate.php
 */

require __DIR__ . '/../bootstrap/app.php';

echo "╔══════════════════════════════════════════╗\n";
echo "║  Database Migration Tool                 ║\n";
echo "╚══════════════════════════════════════════╝\n\n";

$config = require CONFIG_PATH . '/app.php';
$db = new \App\Core\Database($config['database']);

$migrationsDir = BASE_PATH . '/database/migrations';
$files = glob($migrationsDir . '/*.sql');
sort($files);

echo "Found " . count($files) . " migration files\n\n";

foreach ($files as $file) {
    $filename = basename($file);
    echo "Running: {$filename}... ";
    
    try {
        $sql = file_get_contents($file);
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $db->query($statement);
            }
        }
        
        echo "✓ Done\n";
    } catch (\Exception $e) {
        echo "✗ Error: " . $e->getMessage() . "\n";
    }
}

echo "\n✓ All migrations completed!\n";
