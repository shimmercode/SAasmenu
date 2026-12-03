<?php
namespace App\Core;

use App\Core\Database;
use App\App;

abstract class Model {
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $hidden = [];
    protected array $casts = [];
    protected array $attributes = [];
    
    protected static function db(): Database {
        return App::getInstance()->make('db');
    }
    
    public function __construct(array $attributes = []) {
        $this->fill($attributes);
    }
    
    public function fill(array $attributes): self {
        foreach ($attributes as $key => $value) {
            if (in_array($key, $this->fillable)) {
                $this->attributes[$key] = $value;
            }
        }
        return $this;
    }
    
    public function __get(string $name) {
        return $this->attributes[$name] ?? null;
    }
    
    public function __set(string $name, $value): void {
        if (in_array($name, $this->fillable)) {
            $this->attributes[$name] = $value;
        }
    }
    
    public function toArray(): array {
        $data = $this->attributes;
        foreach ($this->hidden as $field) {
            unset($data[$field]);
        }
        return $data;
    }
    
    public static function hydrate(array $row): self {
        $instance = new static();
        $instance->attributes = $row;
        return $instance;
    }

    public static function find(int $id): ?self {
        $instance = new static();
        $sql = "SELECT * FROM {$instance->table} WHERE {$instance->primaryKey} = :id LIMIT 1";
        $result = static::db()->fetch($sql, ['id' => $id]);
        
        if (!$result) return null;
        
        return static::hydrate((array) $result);
    }
    
    public static function where(string $column, $operator, $value = null): array {
        $instance = new static();
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $sql = "SELECT * FROM {$instance->table} WHERE {$column} {$operator} :value";
        $results = static::db()->fetchAll($sql, ['value' => $value]);
        
        return array_map(function($row) {
            return static::hydrate((array) $row);
        }, $results);
    }
    
    public static function all(): array {
        $instance = new static();
        $sql = "SELECT * FROM {$instance->table}";
        $results = static::db()->fetchAll($sql);
        
        return array_map(function($row) {
            return static::hydrate((array) $row);
        }, $results);
    }
    
    public function save(): bool {
        if (isset($this->attributes[$this->primaryKey])) {
            return $this->update();
        }
        return $this->insertRecord();
    }
    
    private function insertRecord(): bool {
        $this->attributes['created_at'] = date('Y-m-d H:i:s');
        $this->attributes['updated_at'] = date('Y-m-d H:i:s');
        
        $id = static::db()->insert($this->table, $this->attributes);
        $this->attributes[$this->primaryKey] = $id;
        
        return $id > 0;
    }
    
    private function update(): bool {
        $id = $this->attributes[$this->primaryKey];
        $this->attributes['updated_at'] = date('Y-m-d H:i:s');
        
        $data = $this->attributes;
        unset($data[$this->primaryKey]);
        
        $rows = static::db()->update($this->table, $data, "{$this->primaryKey} = :id", ['id' => $id]);
        
        return $rows > 0;
    }
    
    public function delete(): bool {
        $id = $this->attributes[$this->primaryKey] ?? null;
        if (!$id) return false;
        
        $rows = static::db()->delete($this->table, "{$this->primaryKey} = :id", ['id' => $id]);
        
        return $rows > 0;
    }
    
    public static function create(array $data): self {
        $instance = new static($data);
        $instance->save();
        return $instance;
    }
    
    public static function count(string $where = '1=1', array $params = []): int {
        $instance = new static();
        $sql = "SELECT COUNT(*) as count FROM {$instance->table} WHERE {$where}";
        $result = static::db()->fetch($sql, $params);
        return (int) ($result->count ?? 0);
    }
}
