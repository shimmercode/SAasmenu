<?php
/**
 * Base Model Class
 */

namespace App\Core;

abstract class Model {
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $hidden = [];
    protected array $attributes = [];

    private const ALLOWED_OPERATORS = ['=', '!=', '<>', '<', '<=', '>', '>=', 'LIKE', 'NOT LIKE'];

    public function __construct(array $attributes = []) {
        $this->fill($attributes);
    }

    public function fill(array $attributes): self {
        foreach ($attributes as $key => $value) {
            if (empty($this->fillable) || in_array($key, $this->fillable, true)) {
                $this->attributes[$key] = $value;
            }
        }
        return $this;
    }

    public function __get(string $key) {
        return $this->attributes[$key] ?? null;
    }

    public function __set(string $key, $value): void {
        $this->attributes[$key] = $value;
    }

    public function __isset(string $key): bool {
        return array_key_exists($key, $this->attributes) && $this->attributes[$key] !== null;
    }

    public function toArray(): array {
        $data = $this->attributes;
        foreach ($this->hidden as $hidden) {
            unset($data[$hidden]);
        }
        return $data;
    }

    public function toJson(): string {
        return json_encode($this->toArray(), JSON_UNESCAPED_UNICODE);
    }

    protected static function db(): Database {
        return \App::getInstance()->make('db');
    }

    protected static function hydrate(array $row): static {
        $instance = new static();
        $instance->attributes = $row;
        return $instance;
    }

    private static function assertColumn(string $column): string {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $column)) {
            throw new \InvalidArgumentException("Invalid column name: {$column}");
        }
        return $column;
    }

    public static function all(): array {
        $instance = new static();
        $sql = "SELECT * FROM {$instance->table}";
        $results = static::db()->fetchAll($sql);

        return array_map(function ($row) {
            return static::hydrate((array)$row);
        }, $results);
    }

    public static function find($id): ?static {
        $instance = new static();
        $pk = self::assertColumn($instance->primaryKey);
        $sql = "SELECT * FROM {$instance->table} WHERE {$pk} = :id LIMIT 1";
        $result = static::db()->fetch($sql, ['id' => $id]);

        return $result ? static::hydrate((array)$result) : null;
    }

    public static function findForTenant(int $id, int $tenantId): ?static {
        $instance = new static();
        $pk = self::assertColumn($instance->primaryKey);
        $sql = "SELECT * FROM {$instance->table} WHERE {$pk} = :id AND tenant_id = :tenant_id LIMIT 1";
        $result = static::db()->fetch($sql, ['id' => $id, 'tenant_id' => $tenantId]);

        return $result ? static::hydrate((array)$result) : null;
    }

    public static function where(string $column, $operator, $value = null): array {
        $column = self::assertColumn($column);
        if ($value === null && !in_array(strtoupper((string)$operator), self::ALLOWED_OPERATORS, true)) {
            $value = $operator;
            $operator = '=';
        } else {
            $operator = strtoupper(trim((string)$operator));
            if (!in_array($operator, self::ALLOWED_OPERATORS, true)) {
                throw new \InvalidArgumentException("Invalid SQL operator: {$operator}");
            }
        }

        $instance = new static();
        if ($value === null) {
            $sql = "SELECT * FROM {$instance->table} WHERE {$column} IS NULL";
            $results = static::db()->fetchAll($sql);
        } else {
            $sql = "SELECT * FROM {$instance->table} WHERE {$column} {$operator} :value";
            $results = static::db()->fetchAll($sql, ['value' => $value]);
        }

        return array_map(function ($row) {
            return static::hydrate((array)$row);
        }, $results);
    }

    public static function create(array $data): static {
        $instance = new static($data);
        $instance->save();
        return $instance;
    }

    public function save(): bool {
        $pk = $this->primaryKey;
        $data = $this->attributes;
        unset($data[$pk], $data['created_at'], $data['updated_at']);

        if (isset($this->attributes[$pk])) {
            static::db()->update(
                $this->table,
                $data,
                "{$pk} = :where_pk_id",
                ['where_pk_id' => $this->attributes[$pk]]
            );
            return true;
        }

        $id = static::db()->insert($this->table, $data);
        $this->attributes[$pk] = $id;
        return $id > 0;
    }

    public function delete(): bool {
        $pk = $this->primaryKey;
        if (!isset($this->attributes[$pk])) {
            return false;
        }

        $affected = static::db()->delete(
            $this->table,
            "{$pk} = :id",
            ['id' => $this->attributes[$pk]]
        );

        return $affected > 0;
    }

    public static function count(string $where = '1=1', array $params = []): int {
        $instance = new static();
        $sql = "SELECT COUNT(*) as total FROM {$instance->table} WHERE {$where}";
        $result = static::db()->fetch($sql, $params);
        return (int)($result->total ?? 0);
    }
}
