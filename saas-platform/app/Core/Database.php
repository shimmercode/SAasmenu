<?php
/**
 * Database Connection & Query Builder (PDO)
 */

namespace App\Core;

use PDO;
use PDOException;

class Database {
    private ?PDO $pdo = null;
    private array $config;

    public function __construct(array $config) {
        $this->config = $config;
        if (isset($config['pdo']) && $config['pdo'] instanceof PDO) {
            $this->pdo = $config['pdo'];
        }
    }

    public function getConnection(): PDO {
        if ($this->pdo === null) {
            $this->connect();
        }
        return $this->pdo;
    }

    public function setConnection(PDO $pdo): void {
        $this->pdo = $pdo;
    }

    private function connect(): void {
        $driver = strtolower((string)($this->config['driver'] ?? 'mysql'));
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            if ($driver === 'sqlite') {
                $path = $this->config['path'] ?? $this->config['database'] ?? ':memory:';
                $dsn = str_starts_with((string)$path, 'sqlite:') ? (string)$path : "sqlite:{$path}";
                $this->pdo = new PDO($dsn, null, null, $options);
                $this->pdo->exec('PRAGMA foreign_keys = ON');
                return;
            }

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $this->config['host'] ?? 'localhost',
                $this->config['port'] ?? '3306',
                $this->config['database'] ?? 'digital_menu',
                $this->config['charset'] ?? 'utf8mb4'
            );

            $this->pdo = new PDO(
                $dsn,
                $this->config['username'] ?? '',
                $this->config['password'] ?? '',
                $options
            );
            $this->pdo->exec("SET NAMES 'utf8mb4'");
        } catch (PDOException $e) {
            error_log('Database connection error: ' . $e->getMessage());
            throw new \RuntimeException('Database connection failed', 500);
        }
    }

    public function getDriverName(): string {
        return strtolower((string)$this->getConnection()->getAttribute(PDO::ATTR_DRIVER_NAME));
    }

    public function isIdentifierValid(string $identifier): bool {
        return preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $identifier) === 1;
    }

    private function assertIdentifier(string $identifier): string {
        if (!$this->isIdentifierValid($identifier)) {
            throw new \InvalidArgumentException("Invalid SQL identifier: {$identifier}");
        }
        return $identifier;
    }

    private function normalizeParams(array $params): array {
        $normalized = [];
        foreach ($params as $key => $value) {
            if (is_bool($value)) {
                $normalized[$key] = $value ? 1 : 0;
            } else {
                $normalized[$key] = $value;
            }
        }
        return $normalized;
    }

    public function query(string $sql, array $params = []): \PDOStatement {
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($this->normalizeParams($params));
        return $stmt;
    }

    public function fetch(string $sql, array $params = []) {
        return $this->query($sql, $params)->fetch();
    }

    public function fetchAll(string $sql, array $params = []): array {
        return $this->query($sql, $params)->fetchAll();
    }

    public function insert(string $table, array $data): int {
        $table = $this->assertIdentifier($table);
        if (empty($data)) {
            throw new \InvalidArgumentException('Insert data cannot be empty');
        }
        $keys = array_keys($data);
        foreach ($keys as $key) {
            $this->assertIdentifier((string)$key);
        }
        $fields = implode(', ', $keys);
        $placeholders = ':' . implode(', :', $keys);

        $sql = "INSERT INTO {$table} ({$fields}) VALUES ({$placeholders})";
        $this->query($sql, $data);

        return (int)$this->getConnection()->lastInsertId();
    }

    public function update(string $table, array $data, string $where, array $whereParams = []): int {
        $table = $this->assertIdentifier($table);
        if (empty($data)) {
            return 0;
        }
        $set = [];
        $params = [];

        foreach ($data as $key => $value) {
            $this->assertIdentifier((string)$key);
            $set[] = "{$key} = :set_{$key}";
            $params["set_{$key}"] = $value;
        }

        $setClause = implode(', ', $set);
        $sql = "UPDATE {$table} SET {$setClause} WHERE {$where}";

        $mergedParams = array_merge($params, $whereParams);
        $stmt = $this->query($sql, $mergedParams);

        return $stmt->rowCount();
    }

    public function delete(string $table, string $where, array $params = []): int {
        $table = $this->assertIdentifier($table);
        $sql = "DELETE FROM {$table} WHERE {$where}";
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }

    public function beginTransaction(): bool {
        $pdo = $this->getConnection();
        if ($pdo->inTransaction()) {
            return false;
        }
        return $pdo->beginTransaction();
    }

    public function commit(): bool {
        $pdo = $this->getConnection();
        if (!$pdo->inTransaction()) {
            return false;
        }
        return $pdo->commit();
    }

    public function rollBack(): bool {
        $pdo = $this->getConnection();
        if (!$pdo->inTransaction()) {
            return false;
        }
        return $pdo->rollBack();
    }

    public function inTransaction(): bool {
        return $this->getConnection()->inTransaction();
    }

    public function transaction(callable $callback) {
        $started = $this->beginTransaction();
        try {
            $result = $callback($this);
            if ($started) {
                $this->commit();
            }
            return $result;
        } catch (\Throwable $e) {
            if ($started) {
                $this->rollBack();
            }
            throw $e;
        }
    }
}
