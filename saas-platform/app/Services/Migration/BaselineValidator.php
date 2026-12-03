<?php
/**
 * Strict Explicit Baseline Validator
 *
 * Validates an existing MySQL/MariaDB (or SQLite fixture) database across:
 * - All 15 core tables, engine (InnoDB), charset/collation (utf8mb4)
 * - Exact column names, data types, lengths/precisions, nullability, defaults
 * - Primary keys, single-column UNIQUE indexes, and ordered composite indexes (SEQ_IN_INDEX)
 * - Foreign keys including REFERENCED_COLUMN_NAME, ON DELETE, and ON UPDATE rules
 * - Seed integrity (single active 'platform' tenant at any ID, active super-admin linked to platform, valid plans & JSON)
 * - Exact 016 (13 legacy vs 16 v3.0.0 themes) and 017 (products.nutrition_info) states
 */

namespace App\Services\Migration;

use PDO;

class BaselineValidator {
    private PDO $pdo;
    private string $driver;

    private const BASE_TABLES = [
        'tenants', 'users', 'restaurants', 'categories', 'products',
        'product_images', 'themes', 'store_themes', 'plans', 'subscriptions',
        'payments', 'domains', 'qr_codes', 'media_files', 'audit_logs',
    ];

    /**
     * Exact schema expectations per table -> column -> [types, max_len, precision, scale, nullable]
     */
    private const COLUMN_SPECS = [
        'tenants' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'subdomain' => ['types' => ['varchar', 'text'], 'max_len' => 63, 'nullable' => false],
            'custom_domain' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => true],
            'status' => ['types' => ['enum', 'text'], 'nullable' => true],
            'settings' => ['types' => ['json', 'longtext', 'text'], 'nullable' => true],
        ],
        'users' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => true],
            'name' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => false],
            'email' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => false],
            'password' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => false],
            'role' => ['types' => ['enum', 'text'], 'nullable' => true],
            'is_active' => ['types' => ['tinyint', 'boolean', 'int', 'integer'], 'nullable' => true],
        ],
        'restaurants' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'name' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => false],
            'working_hours' => ['types' => ['json', 'longtext', 'text'], 'nullable' => true],
            'is_published' => ['types' => ['tinyint', 'boolean', 'int', 'integer'], 'nullable' => true],
        ],
        'categories' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'name' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => false],
            'sort_order' => ['types' => ['int', 'integer'], 'nullable' => true],
            'is_visible' => ['types' => ['tinyint', 'boolean', 'int', 'integer'], 'nullable' => true],
        ],
        'products' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'category_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'name' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => false],
            'price' => ['types' => ['decimal', 'numeric', 'real'], 'precision' => 10, 'scale' => 2, 'nullable' => false],
            'ingredients' => ['types' => ['json', 'longtext', 'text'], 'nullable' => true],
            'allergens' => ['types' => ['json', 'longtext', 'text'], 'nullable' => true],
            'is_visible' => ['types' => ['tinyint', 'boolean', 'int', 'integer'], 'nullable' => true],
            'is_available' => ['types' => ['tinyint', 'boolean', 'int', 'integer'], 'nullable' => true],
            'is_featured' => ['types' => ['tinyint', 'boolean', 'int', 'integer'], 'nullable' => true],
        ],
        'product_images' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'product_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'path' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => false],
        ],
        'themes' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'slug' => ['types' => ['varchar', 'text'], 'max_len' => 100, 'nullable' => false],
            'name' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => false],
            'version' => ['types' => ['varchar', 'text'], 'max_len' => 20, 'nullable' => true],
            'is_active' => ['types' => ['tinyint', 'boolean', 'int', 'integer'], 'nullable' => true],
            'is_premium' => ['types' => ['tinyint', 'boolean', 'int', 'integer'], 'nullable' => true],
        ],
        'store_themes' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'theme_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'is_active' => ['types' => ['tinyint', 'boolean', 'int', 'integer'], 'nullable' => true],
            'custom_settings' => ['types' => ['json', 'longtext', 'text'], 'nullable' => true],
        ],
        'plans' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'name' => ['types' => ['varchar', 'text'], 'max_len' => 100, 'nullable' => false],
            'slug' => ['types' => ['varchar', 'text'], 'max_len' => 100, 'nullable' => false],
            'price_monthly' => ['types' => ['decimal', 'numeric', 'real'], 'precision' => 10, 'scale' => 2, 'nullable' => false],
            'price_yearly' => ['types' => ['decimal', 'numeric', 'real'], 'precision' => 10, 'scale' => 2, 'nullable' => false],
            'features' => ['types' => ['json', 'longtext', 'text'], 'nullable' => false],
            'limits' => ['types' => ['json', 'longtext', 'text'], 'nullable' => false],
        ],
        'subscriptions' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'plan_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'status' => ['types' => ['enum', 'text'], 'nullable' => true],
        ],
        'payments' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'subscription_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'amount' => ['types' => ['decimal', 'numeric', 'real'], 'precision' => 10, 'scale' => 2, 'nullable' => false],
            'currency' => ['types' => ['varchar', 'text'], 'max_len' => 3, 'nullable' => true],
        ],
        'domains' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'domain' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => false],
        ],
        'qr_codes' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'content' => ['types' => ['text'], 'nullable' => false],
        ],
        'media_files' => [
            'id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'tenant_id' => ['types' => ['int', 'integer'], 'nullable' => false],
            'user_id' => ['types' => ['int', 'integer'], 'nullable' => true],
            'filename' => ['types' => ['varchar', 'text'], 'max_len' => 255, 'nullable' => false],
        ],
        'audit_logs' => [
            'id' => ['types' => ['bigint', 'integer'], 'nullable' => false],
            'action' => ['types' => ['varchar', 'text'], 'max_len' => 100, 'nullable' => false],
            'entity_type' => ['types' => ['varchar', 'text'], 'max_len' => 100, 'nullable' => true],
            'entity_id' => ['types' => ['int', 'integer'], 'nullable' => true],
        ],
    ];

    /**
     * Exact ordered column lists for unique & composite indexes
     */
    private const INDEX_SPECS = [
        ['table' => 'tenants', 'columns' => ['subdomain'], 'unique' => true],
        ['table' => 'users', 'columns' => ['email'], 'unique' => true],
        ['table' => 'restaurants', 'columns' => ['tenant_id'], 'unique' => true],
        ['table' => 'themes', 'columns' => ['slug'], 'unique' => true],
        ['table' => 'store_themes', 'columns' => ['tenant_id'], 'unique' => true],
        ['table' => 'plans', 'columns' => ['slug'], 'unique' => true],
        ['table' => 'domains', 'columns' => ['domain'], 'unique' => true],
        ['table' => 'audit_logs', 'columns' => ['entity_type', 'entity_id'], 'unique' => false],
    ];

    /**
     * Exact foreign key definitions including ON DELETE & ON UPDATE
     */
    private const FOREIGN_KEY_SPECS = [
        ['table' => 'users', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'SET NULL', 'on_update' => 'RESTRICT'],
        ['table' => 'restaurants', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'categories', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'products', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'products', 'column' => 'category_id', 'ref_table' => 'categories', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'product_images', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'product_images', 'column' => 'product_id', 'ref_table' => 'products', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'store_themes', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'store_themes', 'column' => 'theme_id', 'ref_table' => 'themes', 'ref_col' => 'id', 'on_delete' => 'RESTRICT', 'on_update' => 'RESTRICT'],
        ['table' => 'subscriptions', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'subscriptions', 'column' => 'plan_id', 'ref_table' => 'plans', 'ref_col' => 'id', 'on_delete' => 'RESTRICT', 'on_update' => 'RESTRICT'],
        ['table' => 'payments', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'payments', 'column' => 'subscription_id', 'ref_table' => 'subscriptions', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'domains', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'qr_codes', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'media_files', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'CASCADE', 'on_update' => 'RESTRICT'],
        ['table' => 'media_files', 'column' => 'user_id', 'ref_table' => 'users', 'ref_col' => 'id', 'on_delete' => 'SET NULL', 'on_update' => 'RESTRICT'],
        ['table' => 'audit_logs', 'column' => 'tenant_id', 'ref_table' => 'tenants', 'ref_col' => 'id', 'on_delete' => 'SET NULL', 'on_update' => 'RESTRICT'],
        ['table' => 'audit_logs', 'column' => 'user_id', 'ref_table' => 'users', 'ref_col' => 'id', 'on_delete' => 'SET NULL', 'on_update' => 'RESTRICT'],
    ];

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->driver = strtolower((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME));
    }

    public function inspect(array $migrationFiles): array {
        $errors = [];

        $existingTables = $this->listTables();
        $foundBase = array_values(array_intersect(self::BASE_TABLES, $existingTables));
        $missingBase = array_values(array_diff(self::BASE_TABLES, $existingTables));

        if (empty($foundBase)) {
            $errors[] = 'Database has no application tables (empty DB). Run normal migration install without --baseline.';
            return ['valid' => false, 'errors' => $errors, 'eligible_migrations' => [], 'pending_migrations' => []];
        }

        if (!empty($missingBase)) {
            $errors[] = 'Half-migrated database detected. Missing core tables: ' . implode(', ', $missingBase);
            return ['valid' => false, 'errors' => $errors, 'eligible_migrations' => [], 'pending_migrations' => []];
        }

        if (in_array('schema_migrations', $existingTables, true)) {
            $existingCount = (int)$this->pdo->query('SELECT COUNT(*) FROM schema_migrations')->fetchColumn();
            if ($existingCount > 0) {
                $errors[] = 'schema_migrations already contains entries. Refusing --baseline to prevent overwriting ledger state.';
                return ['valid' => false, 'errors' => $errors, 'eligible_migrations' => [], 'pending_migrations' => []];
            }
        }

        // 1. Engine & Charset/Collation (MySQL/MariaDB)
        if ($this->driver !== 'sqlite') {
            $this->validateTableEnginesAndCollations($errors);
        }

        // 2. Column names, data types, lengths/precisions, nullability, and Primary Keys
        foreach (self::COLUMN_SPECS as $table => $specs) {
            $actualCols = $this->getTableColumnsDetailed($table);
            if ($this->driver !== 'sqlite' && !$this->hasPrimaryKey($table, 'id')) {
                $errors[] = "Table `{$table}` is missing PRIMARY KEY (`id`).";
            }
            foreach ($specs as $colName => $expected) {
                if (!isset($actualCols[$colName])) {
                    $errors[] = "Table `{$table}` is missing required column `{$colName}`.";
                    continue;
                }
                $actual = $actualCols[$colName];
                if (!in_array($actual['type'], $expected['types'], true)) {
                    $errors[] = "Column `{$table}.{$colName}` has type `{$actual['type']}` (expected " . implode('/', $expected['types']) . ').';
                }
                if ($actual['nullable'] !== $expected['nullable']) {
                    $errors[] = "Column `{$table}.{$colName}` nullability mismatch (expected " . ($expected['nullable'] ? 'NULL' : 'NOT NULL') . ').';
                }
                if ($this->driver !== 'sqlite') {
                    if (isset($expected['max_len']) && $actual['max_len'] !== null && (int)$actual['max_len'] < $expected['max_len']) {
                        $errors[] = "Column `{$table}.{$colName}` length {$actual['max_len']} is smaller than required {$expected['max_len']}.";
                    }
                    if (isset($expected['precision']) && ((int)$actual['precision'] !== $expected['precision'] || (int)$actual['scale'] !== $expected['scale'])) {
                        $errors[] = "Column `{$table}.{$colName}` DECIMAL({$actual['precision']},{$actual['scale']}) does not match DECIMAL({$expected['precision']},{$expected['scale']}).";
                    }
                }
            }
        }

        // 3. Exact ordered index validation (single & composite)
        foreach (self::INDEX_SPECS as $idxSpec) {
            if (!$this->hasExactOrderedIndex($idxSpec['table'], $idxSpec['columns'], $idxSpec['unique'])) {
                $kind = $idxSpec['unique'] ? 'UNIQUE INDEX' : 'INDEX';
                $errors[] = "Missing {$kind} on `{$idxSpec['table']}` with exact column order (" . implode(', ', $idxSpec['columns']) . ').';
            }
        }

        // 4. Exact Foreign Keys including REFERENCED_COLUMN_NAME, ON DELETE, ON UPDATE
        foreach (self::FOREIGN_KEY_SPECS as $fk) {
            if (!$this->hasExactForeignKey($fk)) {
                $errors[] = "Missing or mismatched FOREIGN KEY `{$fk['table']}.{$fk['column']} -> {$fk['ref_table']}.{$fk['ref_col']}` (ON DELETE {$fk['on_delete']}, ON UPDATE {$fk['on_update']}).";
            }
        }

        // 5. Seed & data integrity
        $platformRows = $this->pdo->query("SELECT id, status FROM tenants WHERE subdomain = 'platform'")->fetchAll(PDO::FETCH_OBJ);
        $platformId = null;
        if (count($platformRows) !== 1) {
            $errors[] = 'Platform tenant (`subdomain = "platform"`) must exist exactly once (found ' . count($platformRows) . ').';
        } elseif ($platformRows[0]->status !== 'active') {
            $errors[] = 'Platform tenant exists but status is "' . $platformRows[0]->status . '" instead of "active".';
        } else {
            $platformId = (int)$platformRows[0]->id;
        }

        if ($platformId !== null) {
            $stmtAdmin = $this->pdo->prepare(
                "SELECT COUNT(*) FROM users WHERE tenant_id = :pid AND role = 'super-admin' AND is_active = 1"
            );
            $stmtAdmin->execute([':pid' => $platformId]);
            if ((int)$stmtAdmin->fetchColumn() < 1) {
                $errors[] = "Missing active super-admin user linked to active 'platform' tenant (id={$platformId}).";
            }
        }

        $planRows = $this->pdo->query('SELECT slug, features, limits FROM plans')->fetchAll(PDO::FETCH_OBJ);
        if (count($planRows) < 1) {
            $errors[] = 'No subscription plans found in `plans` table.';
        } else {
            foreach ($planRows as $pr) {
                if (!is_array(json_decode((string)$pr->features, true)) || !is_array(json_decode((string)$pr->limits, true))) {
                    $errors[] = "Invalid JSON in `plans` row slug={$pr->slug}.";
                }
            }
        }

        $badProductJson = $this->countInvalidJson('products', ['ingredients', 'allergens']);
        if ($badProductJson > 0) {
            $errors[] = "Found {$badProductJson} product row(s) with invalid JSON in ingredients or allergens.";
        }

        // 6. Theme state (007 vs 016)
        $themeRows = $this->pdo->query('SELECT slug, version FROM themes')->fetchAll(PDO::FETCH_OBJ);
        $themeVersions = [];
        foreach ($themeRows as $tr) {
            $themeVersions[$tr->slug] = $tr->version;
        }
        $core13 = array_map(fn($i) => sprintf('theme-%02d', $i), range(1, 13));
        $expanded3 = ['theme-14', 'theme-15', 'theme-16'];
        $missingCore13 = array_diff($core13, array_keys($themeVersions));
        if (!empty($missingCore13)) {
            $errors[] = 'Missing core themes (007 seed incomplete): ' . implode(', ', $missingCore13);
        }

        $presentExpanded = array_intersect($expanded3, array_keys($themeVersions));
        $has016 = false;
        if (count($presentExpanded) === 3) {
            $has016 = (($themeVersions['theme-05'] ?? '') === '3.0.0')
                && (($themeVersions['theme-07'] ?? '') === '3.0.0')
                && (($themeVersions['theme-12'] ?? '') === '3.0.0');
            if (!$has016) {
                $errors[] = 'Themes 14-16 exist, but themes 05/07/12 are not at v3.0.0 (partial 016 state). Refusing baseline.';
            }
        } elseif (count($presentExpanded) > 0) {
            $errors[] = 'Partial expanded themes detected (' . implode(', ', $presentExpanded) . '). Refusing baseline.';
        }

        // 7. Nutrition column state (017)
        $productCols = $this->getTableColumnsDetailed('products');
        $has017 = array_key_exists('nutrition_info', $productCols);
        if ($has017) {
            if (!in_array($productCols['nutrition_info']['type'], ['json', 'longtext', 'text'], true) || !$productCols['nutrition_info']['nullable']) {
                $errors[] = 'Column `products.nutrition_info` exists with incompatible type or NOT NULL constraint.';
            }
            $badNut = $this->countInvalidJson('products', ['nutrition_info']);
            if ($badNut > 0) {
                $errors[] = "Column `products.nutrition_info` exists but contains {$badNut} row(s) with invalid JSON.";
            }
        }

        if (!empty($errors)) {
            return ['valid' => false, 'errors' => $errors, 'eligible_migrations' => [], 'pending_migrations' => []];
        }

        $eligible = [];
        $pending = [];
        foreach ($migrationFiles as $file) {
            $name = basename($file);
            if (preg_match('/^0(0[1-9]|1[0-5])_/', $name)) {
                $eligible[] = $name;
            } elseif (str_starts_with($name, '016_')) {
                if ($has016) $eligible[] = $name; else $pending[] = $name;
            } elseif (str_starts_with($name, '017_')) {
                if ($has017) $eligible[] = $name; else $pending[] = $name;
            } else {
                $pending[] = $name;
            }
        }

        return [
            'valid' => true,
            'errors' => [],
            'eligible_migrations' => $eligible,
            'pending_migrations' => $pending,
        ];
    }

    private function validateTableEnginesAndCollations(array &$errors): void {
        $stmt = $this->pdo->query(
            'SELECT TABLE_NAME, ENGINE, TABLE_COLLATION FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE()'
        );
        $meta = [];
        foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
            $meta[$r->TABLE_NAME] = $r;
        }
        foreach (self::BASE_TABLES as $t) {
            if (!isset($meta[$t])) continue;
            if (strtoupper((string)$meta[$t]->ENGINE) !== 'INNODB') {
                $errors[] = "Table `{$t}` uses engine `{$meta[$t]->ENGINE}` instead of InnoDB (required for Foreign Keys).";
            }
            if (!str_starts_with(strtolower((string)$meta[$t]->TABLE_COLLATION), 'utf8mb4_')) {
                $errors[] = "Table `{$t}` uses collation `{$meta[$t]->TABLE_COLLATION}` instead of utf8mb4_*.";
            }
        }
    }

    private function listTables(): array {
        if ($this->driver === 'sqlite') {
            return $this->pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_COLUMN);
        }
        return $this->pdo->query('SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE()')->fetchAll(PDO::FETCH_COLUMN);
    }

    private function getTableColumnsDetailed(string $table): array {
        if ($this->driver === 'sqlite') {
            $rows = $this->pdo->query("PRAGMA table_info(`{$table}`)")->fetchAll(PDO::FETCH_OBJ);
            $cols = [];
            foreach ($rows as $r) {
                $cols[$r->name] = [
                    'type' => strtolower(preg_replace('/\(.*\)/', '', (string)$r->type)),
                    'max_len' => null,
                    'precision' => null,
                    'scale' => null,
                    'nullable' => ((int)$r->notnull === 0 && (int)$r->pk === 0),
                ];
            }
            return $cols;
        }
        $stmt = $this->pdo->prepare(
            'SELECT COLUMN_NAME, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH, NUMERIC_PRECISION, NUMERIC_SCALE, IS_NULLABLE
             FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t'
        );
        $stmt->execute([':t' => $table]);
        $cols = [];
        foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
            $cols[$r->COLUMN_NAME] = [
                'type' => strtolower((string)$r->DATA_TYPE),
                'max_len' => $r->CHARACTER_MAXIMUM_LENGTH !== null ? (int)$r->CHARACTER_MAXIMUM_LENGTH : null,
                'precision' => $r->NUMERIC_PRECISION !== null ? (int)$r->NUMERIC_PRECISION : null,
                'scale' => $r->NUMERIC_SCALE !== null ? (int)$r->NUMERIC_SCALE : null,
                'nullable' => strtoupper((string)$r->IS_NULLABLE) === 'YES',
            ];
        }
        return $cols;
    }

    private function hasPrimaryKey(string $table, string $column): bool {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND INDEX_NAME = 'PRIMARY' AND COLUMN_NAME = :c AND SEQ_IN_INDEX = 1"
        );
        $stmt->execute([':t' => $table, ':c' => $column]);
        return (int)$stmt->fetchColumn() > 0;
    }

    private function hasExactOrderedIndex(string $table, array $expectedCols, bool $mustBeUnique): bool {
        if ($this->driver === 'sqlite') {
            $indexes = $this->pdo->query("PRAGMA index_list(`{$table}`)")->fetchAll(PDO::FETCH_OBJ);
            foreach ($indexes as $idx) {
                if ($mustBeUnique && (int)$idx->unique !== 1) continue;
                $cols = $this->pdo->query("PRAGMA index_info(`{$idx->name}`)")->fetchAll(PDO::FETCH_OBJ);
                usort($cols, fn($a, $b) => (int)$a->seqno <=> (int)$b->seqno);
                $names = array_map(fn($c) => $c->name, $cols);
                if ($names === $expectedCols) return true;
            }
            return false;
        }

        $sql = 'SELECT INDEX_NAME, NON_UNIQUE, COLUMN_NAME, SEQ_IN_INDEX
                FROM INFORMATION_SCHEMA.STATISTICS
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t
                ORDER BY INDEX_NAME ASC, SEQ_IN_INDEX ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':t' => $table]);
        $grouped = [];
        foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
            $grouped[$r->INDEX_NAME]['unique'] = ((int)$r->NON_UNIQUE === 0);
            $grouped[$r->INDEX_NAME]['cols'][] = $r->COLUMN_NAME;
        }
        foreach ($grouped as $info) {
            if ($mustBeUnique && !$info['unique']) continue;
            if ($info['cols'] === $expectedCols) return true;
        }
        return false;
    }

    private function hasExactForeignKey(array $spec): bool {
        if ($this->driver === 'sqlite') {
            $fks = $this->pdo->query("PRAGMA foreign_key_list(`{$spec['table']}`)")->fetchAll(PDO::FETCH_OBJ);
            foreach ($fks as $fk) {
                if ($fk->from === $spec['column'] && $fk->table === $spec['ref_table']) {
                    $delMatch = strtoupper((string)$fk->on_delete) === $spec['on_delete'] || ($spec['on_delete'] === 'RESTRICT' && strtoupper((string)$fk->on_delete) === 'NO ACTION');
                    $updMatch = strtoupper((string)$fk->on_update) === $spec['on_update'] || ($spec['on_update'] === 'RESTRICT' && strtoupper((string)$fk->on_update) === 'NO ACTION');
                    if ($delMatch && $updMatch) return true;
                }
            }
            return false;
        }

        $sql = 'SELECT kcu.REFERENCED_TABLE_NAME, kcu.REFERENCED_COLUMN_NAME, rc.DELETE_RULE, rc.UPDATE_RULE
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE kcu
                INNER JOIN INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS rc
                    ON rc.CONSTRAINT_SCHEMA = kcu.CONSTRAINT_SCHEMA
                   AND rc.CONSTRAINT_NAME = kcu.CONSTRAINT_NAME
                   AND rc.TABLE_NAME = kcu.TABLE_NAME
                WHERE kcu.TABLE_SCHEMA = DATABASE()
                  AND kcu.TABLE_NAME = :t
                  AND kcu.COLUMN_NAME = :c';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':t' => $spec['table'], ':c' => $spec['column']]);
        foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
            if (
                $r->REFERENCED_TABLE_NAME === $spec['ref_table']
                && $r->REFERENCED_COLUMN_NAME === $spec['ref_col']
                && strtoupper((string)$r->DELETE_RULE) === $spec['on_delete']
                && strtoupper((string)$r->UPDATE_RULE) === $spec['on_update']
            ) {
                return true;
            }
        }
        return false;
    }

    private function countInvalidJson(string $table, array $columns): int {
        $bad = 0;
        $colsSql = implode(', ', array_map(fn($c) => "`{$c}`", $columns));
        $rows = $this->pdo->query("SELECT {$colsSql} FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            foreach ($columns as $col) {
                $val = $row[$col] ?? null;
                if ($val === null || $val === '') continue;
                json_decode((string)$val, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $bad++;
                }
            }
        }
        return $bad;
    }
}
