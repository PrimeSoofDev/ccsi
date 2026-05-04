<?php

namespace App\Core;

/**
 * Base Model Class
 * 
 * Provides common ORM functionality for all models
 * - Database query building
 * - Attribute casting
 * - Relationships
 * - Timestamps
 */
abstract class BaseModel
{
    protected string $table;
    protected array $fillable = [];
    protected array $hidden = [];
    protected array $casts = [];
    protected array $attributes = [];
    protected array $original = [];
    protected bool $exists = false;
    protected bool $timestamps = true;

    protected static ?Database $connection = null;

    /**
     * Get table name
     */
    public function getTable(): string
    {
        if (isset($this->table)) {
            return $this->table;
        }
        
        // Auto-generate from class name
        $class = class_basename(static::class);
        return strtolower($class) . 's';
    }

    /**
     * Get database connection
     */
    protected static function db(): Database
    {
        return static::$connection ??= app('db');
    }

    /**
     * Create new query builder
     */
    public static function query(): QueryBuilder
    {
        return new QueryBuilder(static::class);
    }

    /**
     * Find by primary key
     */
    public static function find($id): ?self
    {
        return static::where('id', '=', $id)->first();
    }

    /**
     * Find or fail
     */
    public static function findOrFail($id): self
    {
        $model = static::find($id);
        if (!$model) {
            throw new \Exception("Model not found: {$id}");
        }
        return $model;
    }

    /**
     * Get all records
     */
    public static function all(): array
    {
        return static::query()->get();
    }

    /**
     * Start where clause
     */
    public static function where(string $column, string $operator, $value): QueryBuilder
    {
        return static::query()->where($column, $operator, $value);
    }

    /**
     * Create new model instance
     */
    public static function create(array $data): self
    {
        $model = new static();
        $model->fill($data);
        $model->save();
        return $model;
    }

    /**
     * Fill model with data
     */
    public function fill(array $data): self
    {
        foreach ($data as $key => $value) {
            if (in_array($key, $this->fillable)) {
                $this->attributes[$key] = $value;
            }
        }
        return $this;
    }

    /**
     * Save model to database
     */
    public function save(): bool
    {
        if ($this->timestamps) {
            $this->attributes['updated_at'] = date('Y-m-d H:i:s');
            if (!$this->exists) {
                $this->attributes['created_at'] = date('Y-m-d H:i:s');
            }
        }

        try {
            if ($this->exists) {
                // Update
                $query = "UPDATE {$this->getTable()} SET ";
                $updates = [];
                $values = [];
                foreach ($this->attributes as $key => $value) {
                    if ($key !== 'id') {
                        $updates[] = "{$key} = ?";
                        $values[] = $value;
                    }
                }
                $query .= implode(', ', $updates);
                $query .= " WHERE id = ?";
                
                $stmt = static::db()->getPdo()->prepare($query);
                $id = $this->attributes['id'];
                $stmt->execute([...$values, $id]);
            } else {
                // Insert
                $columns = implode(', ', array_keys($this->attributes));
                $placeholders = implode(', ', array_fill(0, count($this->attributes), '?'));
                $query = "INSERT INTO {$this->getTable()} ({$columns}) VALUES ({$placeholders})";
                
                $stmt = static::db()->getPdo()->prepare($query);
                $stmt->execute(array_values($this->attributes));
                
                $this->attributes['id'] = static::db()->getPdo()->lastInsertId();
                $this->exists = true;
            }
        } catch (\PDOException $e) {
            // Re-throw as standard exception with more detail
            throw new \Exception("Database Error [{$this->getTable()}]: " . $e->getMessage());
        }

        return true;
    }

    /**
     * Update model
     */
    public function update(array $data): bool
    {
        $this->fill($data);
        return $this->save();
    }

    /**
     * Delete model
     */
    public function delete(): bool
    {
        if (!$this->exists) {
            return false;
        }

        $query = "DELETE FROM {$this->getTable()} WHERE id = ?";
        $stmt = static::db()->getPdo()->prepare($query);
        return $stmt->execute([$this->attributes['id']]);
    }

    /**
     * Get attribute
     */
    public function __get(string $key)
    {
        return $this->attributes[$key] ?? null;
    }

    /**
     * Set attribute
     */
    public function __set(string $key, $value)
    {
        $this->attributes[$key] = $value;
    }

    /**
     * Convert to array
     */
    public function toArray(): array
    {
        $data = $this->attributes;
        
        // Remove hidden attributes
        foreach ($this->hidden as $field) {
            unset($data[$field]);
        }
        
        return $data;
    }

    /**
     * Convert to JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray());
    }

    /**
     * Set existence state
     */
    public function setExists(bool $exists): void
    {
        $this->exists = $exists;
    }
}
