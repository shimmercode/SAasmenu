<?php
/**
 * Safe Migration Runner
 *
 * - Numerical deterministic execution order
 * - SHA-256 checksum verification against schema_migrations ledger
 * - MySQL/MariaDB advisory lock (GET_LOCK / RELEASE_LOCK) on the same PDO connection
 * - SQL_MODE-aware SqlStatementSplitter (NO_BACKSLASH_ESCAPES, ANSI_QUOTES)
 * - PHP/PDO precondition verification before 002 super-admin seed (no artificial SQL errors)
 * - Safe handling of DDL implicit commit vs DML transactions
 * - Explicit validated --baseline for pre-existing databases
 * - Read-only --inspect mode for failed/running ledger diagnostics
 * - Strict error reporting with secret redaction and non-zero exit codes
 */

namespace App\Services\Migration;

use PDO;

class MigrationRunner {
    private PDO $pdo;
    private MigrationLedger $ledger;
    private string $migrationsDir;
    private array $dbConfig;

    public function __construct(PDO $pdo, string $migrationsDir, array $dbConfig = []) {
        $this->pdo = $pdo;
        $this->ledger = new MigrationLedger($pdo);
        $this->migrationsDir = rtrim($migrationsDir, '/');
        $this->dbConfig = $dbConfig;
    }

    /**
     * @return array{exit_code: int, results: array, message: string}
     */
    public function run(array $options = []): array {
        $mode = 'migrate';
        if (!empty($options['inspect'])) {
            $mode = 'inspect';
        } elseif (!empty($options['status'])) {
            $mode = 'status';
        } elseif (!empty($options['baseline'])) {
            $mode = 'baseline';
        } elseif (!empty($options['dry_run'])) {
            $mode = 'dry-run';
        }

        $files = $this->getMigrationFiles();
        if (empty($files)) {
            return ['exit_code' => 1, 'results' => [], 'message' => 'No migration files found.'];
        }

        $dbName = (string)($this->dbConfig['database'] ?? 'digital_menu');
        // 17 + 24 = 41 chars (safely within MySQL/MariaDB 64-char lock name limit)
        $lockName = 'saasmenu_migrate_' . substr(hash('sha256', $dbName), 0, 24);

        if ($mode === 'status') {
            $this->ledger->ensureTable();
            return $this->buildStatusReport($files);
        }

        if ($mode === 'inspect') {
            $this->ledger->ensureTable();
            return $this->buildInspectReport($files);
        }

        if (!$this->ledger->acquireLock($lockName, 3)) {
            return [
                'exit_code' => 1,
                'results' => [],
                'message' => 'Another migration process currently holds the database migration lock. Aborting.',
            ];
        }

        try {
            if ($mode === 'baseline') {
                return $this->runBaseline($files);
            }

            $this->ledger->ensureTable();
            $recorded = $this->ledger->getAllIndexed();
            [$noBackslashEscapes, $ansiQuotes] = $this->detectSqlModeFlags();

            // Pre-flight check: verify no failed/running migrations or checksum drift before executing anything
            foreach ($files as $file) {
                $name = basename($file);
                $checksum = $this->computeChecksum($file);
                if (!isset($recorded[$name])) {
                    continue;
                }
                $entry = $recorded[$name];
                if ($entry->status === 'completed') {
                    if ($entry->checksum !== $checksum) {
                        return [
                            'exit_code' => 1,
                            'results' => $this->formatAllStates($files, $recorded),
                            'message' => "Checksum mismatch for already-completed migration `{$name}` (ledger={$entry->checksum}, file={$checksum}). Aborting.",
                        ];
                    }
                } elseif ($entry->status === 'failed' || $entry->status === 'running') {
                    $stmtInfo = $entry->failed_statement_index ? " at statement #{$entry->failed_statement_index}" : '';
                    $errInfo = $entry->error_message ? " ({$entry->error_message})" : '';
                    return [
                        'exit_code' => 1,
                        'results' => $this->formatAllStates($files, $recorded),
                        'message' => "Migration `{$name}` is in state `{$entry->status}`{$stmtInfo}{$errInfo}. Refusing automatic re-run; run --inspect to examine DB state before manual repair.",
                    ];
                }
            }

            if ($mode === 'dry-run') {
                $preview = [];
                foreach ($files as $file) {
                    $name = basename($file);
                    $stmts = SqlStatementSplitter::split((string)file_get_contents($file), $noBackslashEscapes, $ansiQuotes);
                    $preview[] = [
                        'migration' => $name,
                        'status' => isset($recorded[$name]) ? 'skip (completed)' : 'pending (' . count($stmts) . ' statements)',
                    ];
                }
                return ['exit_code' => 0, 'results' => $preview, 'message' => 'Dry run passed pre-flight checks.'];
            }

            $batch = $this->ledger->getNextBatchNumber();
            $results = [];

            foreach ($files as $file) {
                $name = basename($file);
                $checksum = $this->computeChecksum($file);

                if (isset($recorded[$name]) && $recorded[$name]->status === 'completed') {
                    $results[] = ['migration' => $name, 'status' => 'skipped', 'detail' => 'already completed'];
                    continue;
                }

                // Explicit PHP/PDO precondition check before running 002 super-admin seed
                $this->verifyPreconditions($name);

                $sql = (string)file_get_contents($file);
                $statements = SqlStatementSplitter::split($sql, $noBackslashEscapes, $ansiQuotes);
                $classification = SqlStatementSplitter::classifyStatements($statements);

                $this->ledger->markRunning($name, $checksum, $batch);

                $useTx = !$classification['has_ddl'] && $classification['has_dml'];
                $txStarted = false;
                if ($useTx) {
                    $txStarted = $this->pdo->beginTransaction();
                }

                $currentIdx = 0;
                try {
                    foreach ($statements as $idx => $stmtSql) {
                        $currentIdx = $idx + 1;
                        $this->pdo->exec($stmtSql);
                    }

                    if ($txStarted && $this->pdo->inTransaction()) {
                        $this->pdo->commit();
                    }

                    $this->verifyPostconditions($name);

                    $this->ledger->markCompleted($name);
                    $results[] = [
                        'migration' => $name,
                        'status' => 'completed',
                        'detail' => count($statements) . ' statement(s)',
                    ];
                } catch (\Throwable $e) {
                    if ($txStarted && $this->pdo->inTransaction()) {
                        $this->pdo->rollBack();
                    }
                    $safeError = $this->sanitizeError($e->getMessage());
                    $this->ledger->markFailed($name, $currentIdx, $safeError);

                    $results[] = [
                        'migration' => $name,
                        'status' => 'failed',
                        'detail' => "statement #{$currentIdx}: {$safeError}",
                    ];

                    $ddlNotice = $classification['has_ddl']
                        ? ' [DDL implicit-commit notice: earlier statements in this migration may remain applied in DB]'
                        : '';

                    return [
                        'exit_code' => 1,
                        'results' => $results,
                        'message' => "Migration `{$name}` failed at statement #{$currentIdx}: {$safeError}{$ddlNotice}",
                    ];
                }
            }

            return ['exit_code' => 0, 'results' => $results, 'message' => 'All migrations processed successfully.'];
        } catch (\Throwable $e) {
            return [
                'exit_code' => 1,
                'results' => $results ?? [],
                'message' => $this->sanitizeError($e->getMessage()),
            ];
        } finally {
            $this->ledger->releaseLock($lockName);
        }
    }

    /**
     * Explicit PHP/PDO precondition verification (e.g. exact single active 'platform' tenant for 002).
     */
    private function verifyPreconditions(string $migrationName): void {
        if ($migrationName === '002_create_users_table.sql') {
            $rows = $this->pdo->query("SELECT id, status FROM tenants WHERE subdomain = 'platform'")->fetchAll(PDO::FETCH_OBJ);
            if (count($rows) !== 1) {
                throw new \RuntimeException(
                    "Precondition failed for {$migrationName}: expected exactly 1 'platform' tenant row, found " . count($rows) . '.'
                );
            }
            if ($rows[0]->status !== 'active') {
                throw new \RuntimeException(
                    "Precondition failed for {$migrationName}: 'platform' tenant status is '{$rows[0]->status}', expected 'active'."
                );
            }
        }
    }

    /**
     * Verify post-conditions after critical seed migrations.
     */
    private function verifyPostconditions(string $migrationName): void {
        if ($migrationName === '002_create_users_table.sql') {
            $cnt = (int)$this->pdo->query(
                "SELECT COUNT(*) FROM users u INNER JOIN tenants t ON t.id = u.tenant_id
                 WHERE t.subdomain = 'platform' AND u.email = 'admin@platform.com' AND u.role = 'super-admin'"
            )->fetchColumn();
            if ($cnt !== 1) {
                throw new \RuntimeException(
                    "Postcondition failed for {$migrationName}: Super Admin user was not linked to active 'platform' tenant."
                );
            }
        }
    }

    /**
     * Query active SESSION sql_mode flags on MySQL/MariaDB.
     *
     * @return array{0: bool, 1: bool} [noBackslashEscapes, ansiQuotes]
     */
    private function detectSqlModeFlags(): array {
        if ($this->ledger->getDriver() === 'sqlite') {
            return [false, false];
        }
        try {
            $mode = strtoupper((string)$this->pdo->query('SELECT @@SESSION.sql_mode')->fetchColumn());
            return [
                str_contains($mode, 'NO_BACKSLASH_ESCAPES'),
                str_contains($mode, 'ANSI_QUOTES'),
            ];
        } catch (\Throwable $e) {
            return [false, false];
        }
    }

    private function runBaseline(array $files): array {
        $validator = new BaselineValidator($this->pdo);
        $report = $validator->inspect($files);
        if (!$report['valid']) {
            return [
                'exit_code' => 1,
                'results' => [],
                'message' => "Baseline validation failed:\n - " . implode("\n - ", $report['errors']),
            ];
        }

        $this->ledger->ensureTable();
        $batch = $this->ledger->getNextBatchNumber();
        $results = [];

        foreach ($files as $file) {
            $name = basename($file);
            $checksum = $this->computeChecksum($file);
            if (in_array($name, $report['eligible_migrations'], true)) {
                $this->ledger->markBaselineCompleted($name, $checksum, $batch);
                $results[] = ['migration' => $name, 'status' => 'baselined', 'detail' => 'verified & recorded'];
            } else {
                $results[] = ['migration' => $name, 'status' => 'pending', 'detail' => 'not applied yet; run migrate.php to apply'];
            }
        }

        return [
            'exit_code' => 0,
            'results' => $results,
            'message' => 'Baseline recorded for ' . count($report['eligible_migrations']) . ' verified migration(s); '
                . count($report['pending_migrations']) . ' pending.',
        ];
    }

    private function buildStatusReport(array $files): array {
        $recorded = $this->ledger->getAllIndexed();
        $rows = [];
        $hasFailure = false;

        foreach ($files as $file) {
            $name = basename($file);
            $checksum = $this->computeChecksum($file);
            if (!isset($recorded[$name])) {
                $rows[] = ['migration' => $name, 'status' => 'pending', 'detail' => 'not executed'];
                continue;
            }
            $entry = $recorded[$name];
            if ($entry->status === 'completed' && $entry->checksum !== $checksum) {
                $hasFailure = true;
                $rows[] = ['migration' => $name, 'status' => 'checksum_mismatch', 'detail' => 'file differs from ledger'];
            } else {
                if ($entry->status !== 'completed') {
                    $hasFailure = true;
                }
                $rows[] = [
                    'migration' => $name,
                    'status' => $entry->status,
                    'detail' => "batch={$entry->batch}" . ($entry->error_message ? " | err={$entry->error_message}" : ''),
                ];
            }
        }

        return [
            'exit_code' => $hasFailure ? 1 : 0,
            'results' => $rows,
            'message' => $hasFailure ? 'One or more migrations require attention.' : 'Ledger is clean.',
        ];
    }

    private function buildInspectReport(array $files): array {
        $recorded = $this->ledger->getAllIndexed();
        $issues = [];
        foreach ($recorded as $name => $entry) {
            if ($entry->status === 'failed' || $entry->status === 'running') {
                $issues[] = [
                    'migration' => $name,
                    'status' => $entry->status,
                    'detail' => sprintf(
                        'batch=%s | started=%s | failed_stmt=%s | ledger_sha256=%s | err=%s',
                        $entry->batch,
                        $entry->started_at ?? 'N/A',
                        $entry->failed_statement_index ?? 'N/A',
                        $entry->checksum,
                        $entry->error_message ?? 'none'
                    ),
                ];
            }
        }

        if (empty($issues)) {
            return ['exit_code' => 0, 'results' => [], 'message' => 'No failed or running migrations in ledger.'];
        }

        return [
            'exit_code' => 1,
            'results' => $issues,
            'message' => 'Inspect DB objects manually against failed_stmt before applying a corrective repair.',
        ];
    }

    private function formatAllStates(array $files, array $recorded): array {
        $rows = [];
        foreach ($files as $file) {
            $name = basename($file);
            $rows[] = [
                'migration' => $name,
                'status' => isset($recorded[$name]) ? $recorded[$name]->status : 'pending',
                'detail' => isset($recorded[$name]) ? ("batch=" . $recorded[$name]->batch) : 'not run',
            ];
        }
        return $rows;
    }

    private function getMigrationFiles(): array {
        $files = glob($this->migrationsDir . '/*.sql') ?: [];
        sort($files, SORT_NATURAL | SORT_FLAG_CASE);
        return $files;
    }

    private function computeChecksum(string $file): string {
        return (string)hash_file('sha256', $file);
    }

    private function sanitizeError(string $msg): string {
        $secrets = array_filter([
            $this->dbConfig['password'] ?? null,
            $this->dbConfig['username'] ?? null,
            $this->dbConfig['host'] ?? null,
        ], fn($v) => is_string($v) && $v !== '' && strlen($v) > 2);

        $clean = str_replace($secrets, '[REDACTED]', $msg);
        $clean = preg_replace('/(password|pwd|pass)=([^\s;]+)/i', '$1=[REDACTED]', $clean);
        return (string)$clean;
    }
}
