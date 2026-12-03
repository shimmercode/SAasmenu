<?php
/**
 * Migration Ledger & Advisory Lock Manager
 *
 * Manages the `schema_migrations` ledger table and MySQL/MariaDB GET_LOCK concurrency lock.
 */

namespace App\Services\Migration;

use PDO;

class MigrationLedger {
    private PDO $pdo;
    private string $driver;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->driver = strtolower((string)$pdo->getAttribute(PDO::ATTR_DRIVER_NAME));
    }

    public function getDriver(): string {
        return $this->driver;
    }

    public function ensureTable(): void {
        if ($this->driver === 'sqlite') {
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS schema_migrations (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    migration TEXT NOT NULL UNIQUE,
                    checksum TEXT NOT NULL,
                    batch INTEGER NOT NULL,
                    status TEXT NOT NULL DEFAULT 'running' CHECK (status IN ('running', 'completed', 'failed')),
                    failed_statement_index INTEGER NULL DEFAULT NULL,
                    started_at TEXT NULL DEFAULT NULL,
                    executed_at TEXT NULL DEFAULT NULL,
                    error_message TEXT NULL
                )
            ");
            return;
        }

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS schema_migrations (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                migration VARCHAR(255) NOT NULL UNIQUE,
                checksum CHAR(64) NOT NULL,
                batch INT UNSIGNED NOT NULL,
                status ENUM('running', 'completed', 'failed') NOT NULL DEFAULT 'running',
                failed_statement_index INT UNSIGNED NULL DEFAULT NULL,
                started_at TIMESTAMP NULL DEFAULT NULL,
                executed_at TIMESTAMP NULL DEFAULT NULL,
                error_message TEXT NULL,
                INDEX idx_batch (batch),
                INDEX idx_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public function acquireLock(string $lockName, int $timeoutSeconds = 5): bool {
        if ($this->driver === 'sqlite') {
            return true;
        }
        $stmt = $this->pdo->prepare('SELECT GET_LOCK(:name, :timeout) AS acquired');
        $stmt->bindValue(':name', $lockName, PDO::PARAM_STR);
        $stmt->bindValue(':timeout', $timeoutSeconds, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        return $row && (int)$row->acquired === 1;
    }

    public function releaseLock(string $lockName): void {
        if ($this->driver === 'sqlite') {
            return;
        }
        try {
            $stmt = $this->pdo->prepare('SELECT RELEASE_LOCK(:name)');
            $stmt->execute([':name' => $lockName]);
        } catch (\Throwable $e) {
            // Do not mask primary exception during cleanup
        }
    }

    public function getAllIndexed(): array {
        $rows = $this->pdo->query('SELECT * FROM schema_migrations ORDER BY migration ASC')->fetchAll(PDO::FETCH_OBJ);
        $indexed = [];
        foreach ($rows as $row) {
            $indexed[$row->migration] = $row;
        }
        return $indexed;
    }

    public function getNextBatchNumber(): int {
        $val = $this->pdo->query('SELECT COALESCE(MAX(batch), 0) FROM schema_migrations')->fetchColumn();
        return ((int)$val) + 1;
    }

    public function markRunning(string $migration, string $checksum, int $batch): void {
        $now = gmdate('Y-m-d H:i:s');
        $existing = $this->getByName($migration);
        if ($existing) {
            $stmt = $this->pdo->prepare(
                "UPDATE schema_migrations
                 SET checksum = :checksum, batch = :batch, status = 'running',
                     failed_statement_index = NULL, started_at = :started_at,
                     executed_at = NULL, error_message = NULL
                 WHERE migration = :migration"
            );
            $stmt->execute([
                ':checksum' => $checksum,
                ':batch' => $batch,
                ':started_at' => $now,
                ':migration' => $migration,
            ]);
            return;
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO schema_migrations (migration, checksum, batch, status, failed_statement_index, started_at, executed_at, error_message)
             VALUES (:migration, :checksum, :batch, 'running', NULL, :started_at, NULL, NULL)"
        );
        $stmt->execute([
            ':migration' => $migration,
            ':checksum' => $checksum,
            ':batch' => $batch,
            ':started_at' => $now,
        ]);
    }

    public function markCompleted(string $migration): void {
        $now = gmdate('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare(
            "UPDATE schema_migrations
             SET status = 'completed', failed_statement_index = NULL, executed_at = :executed_at, error_message = NULL
             WHERE migration = :migration"
        );
        $stmt->execute([
            ':executed_at' => $now,
            ':migration' => $migration,
        ]);
    }

    public function markBaselineCompleted(string $migration, string $checksum, int $batch): void {
        $now = gmdate('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare(
            "INSERT INTO schema_migrations (migration, checksum, batch, status, failed_statement_index, started_at, executed_at, error_message)
             VALUES (:migration, :checksum, :batch, 'completed', NULL, :started_at, :executed_at, NULL)"
        );
        $stmt->execute([
            ':migration' => $migration,
            ':checksum' => $checksum,
            ':batch' => $batch,
            ':started_at' => $now,
            ':executed_at' => $now,
        ]);
    }

    public function markFailed(string $migration, int $statementIndex, string $errorMessage): void {
        $stmt = $this->pdo->prepare(
            "UPDATE schema_migrations
             SET status = 'failed', failed_statement_index = :stmt_idx, error_message = :error_message
             WHERE migration = :migration"
        );
        $stmt->execute([
            ':stmt_idx' => $statementIndex,
            ':error_message' => mb_substr($errorMessage, 0, 4000),
            ':migration' => $migration,
        ]);
    }

    public function getByName(string $migration): ?object {
        $stmt = $this->pdo->prepare('SELECT * FROM schema_migrations WHERE migration = :migration LIMIT 1');
        $stmt->execute([':migration' => $migration]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        return $row ?: null;
    }
}
