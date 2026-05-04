<?php

namespace App\Core;

use PDO;

class QueryBuilder
{
    private string $model;
    private string $table;
    private array $wheres = [];
    private ?int $limit = null;
    private ?string $orderBy = null;
    private array $params = [];

    public function __construct(string $model)
    {
        $this->model = $model;
        $instance = new $model();
        $this->table = $instance->getTable();
    }

    public function where(string $column, $operator, $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }

        $this->wheres[] = "{$column} {$operator} ?";
        $this->params[] = $value;
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->orderBy = "{$column} {$direction}";
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function get(): array
    {
        $query = "SELECT * FROM {$this->table}";
        
        if (!empty($this->wheres)) {
            $query .= " WHERE " . implode(' AND ', $this->wheres);
        }

        if ($this->orderBy) {
            $query .= " ORDER BY {$this->orderBy}";
        }
        
        if ($this->limit) {
            $query .= " LIMIT {$this->limit}";
        }
        
        $db = app('db')->getPdo();
        $stmt = $db->prepare($query);
        $stmt->execute($this->params);
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return array_map(function ($attributes) {
            $instance = new $this->model();
            foreach ($attributes as $key => $value) {
                $instance->$key = $value;
            }
            $instance->setExists(true);
            return $instance;
        }, $results);
    }

    public function all(): array
    {
        return $this->get();
    }

    public function first()
    {
        $this->limit(1);
        $results = $this->get();
        return $results[0] ?? null;
    }

    public function count(): int
    {
        $query = "SELECT COUNT(*) FROM {$this->table}";
        
        if (!empty($this->wheres)) {
            $query .= " WHERE " . implode(' AND ', $this->wheres);
        }
        
        $db = app('db')->getPdo();
        $stmt = $db->prepare($query);
        $stmt->execute($this->params);
        
        return (int) $stmt->fetchColumn();
    }

    public function sum(string $column): float
    {
        $query = "SELECT SUM({$column}) FROM {$this->table}";
        
        if (!empty($this->wheres)) {
            $query .= " WHERE " . implode(' AND ', $this->wheres);
        }
        
        $db = app('db')->getPdo();
        $stmt = $db->prepare($query);
        $stmt->execute($this->params);
        
        return (float) $stmt->fetchColumn();
    }
}
