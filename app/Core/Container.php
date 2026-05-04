<?php

namespace App\Core;

/**
 * Dependency Injection Container
 * 
 * Manages service registration and resolution
 * Supports singleton and transient lifecycle
 */
class Container
{
    private array $bindings = [];
    private array $singletons = [];
    private array $instances = [];

    /**
     * Register a binding
     */
    public function bind(string $key, $value): void
    {
        $this->bindings[$key] = $value;
    }

    /**
     * Register a singleton (shared instance)
     */
    public function singleton(string $key, $value): void
    {
        $this->bindings[$key] = $value;
        $this->singletons[$key] = true;
    }

    /**
     * Resolve a service from container
     */
    public function make(string $key)
    {
        // Check if instance already resolved (singleton)
        if (isset($this->instances[$key])) {
            return $this->instances[$key];
        }
        
        // Check if binding exists
        if (!isset($this->bindings[$key])) {
            // Try to auto-resolve class
            if (class_exists($key)) {
                $instance = $this->resolveClass($key);
                if (isset($this->singletons[$key])) {
                    $this->instances[$key] = $instance;
                }
                return $instance;
            }
            throw new \Exception("Service not found in container: {$key}");
        }
        
        $binding = $this->bindings[$key];
        
        // If binding is a closure, execute it
        if ($binding instanceof \Closure) {
            $instance = $binding($this);
        } else if (is_string($binding) && class_exists($binding)) {
            // If binding is a class name, resolve it
            $instance = $this->resolveClass($binding);
        } else {
            $instance = $binding;
        }
        
        // Cache singleton
        if (isset($this->singletons[$key])) {
            $this->instances[$key] = $instance;
        }
        
        return $instance;
    }

    /**
     * Resolve class with dependency injection
     */
    private function resolveClass(string $class)
    {
        $reflection = new \ReflectionClass($class);
        $constructor = $reflection->getConstructor();
        
        if ($constructor === null) {
            return new $class();
        }
        
        $parameters = $constructor->getParameters();
        $dependencies = [];
        
        foreach ($parameters as $parameter) {
            $type = $parameter->getType();
            
            if ($type && !$type->isBuiltin()) {
                $dependency = $this->make($type->getName());
                $dependencies[] = $dependency;
            } else if ($parameter->isDefaultValueAvailable()) {
                $dependencies[] = $parameter->getDefaultValue();
            } else {
                throw new \Exception("Cannot resolve parameter: {$parameter->getName()}");
            }
        }
        
        return new $class(...$dependencies);
    }

    /**
     * Check if binding exists
     */
    public function has(string $key): bool
    {
        return isset($this->bindings[$key]);
    }

    /**
     * Get a service (alias for make)
     */
    public function get(string $key)
    {
        return $this->make($key);
    }
}
