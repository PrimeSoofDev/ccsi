<?php

namespace App\Core;

/**
 * Router Class
 * 
 * Maps HTTP requests to controller actions
 * Supports:
 * - RESTful routing
 * - Named routes
 * - Route groups
 * - Middleware per route
 */
class Router
{
    private Container $container;
    private array $routes = [];
    private string $currentGroup = '';
    private array $groupMiddleware = [];
    private ?string $matchedRoute = null;
    private array $routeParams = [];

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    /**
     * Load all route definitions
     */
    public function loadRoutes(): void
    {
        $routeFiles = [
            APP_PATH . '/Routes/web.php',
            APP_PATH . '/Routes/api.php',
            APP_PATH . '/Routes/admin.php',
            APP_PATH . '/Routes/auth.php',
        ];
        
        foreach ($routeFiles as $file) {
            if (file_exists($file)) {
                require $file;
            }
        }
    }

    /**
     * Register GET route
     */
    public function get(string $path, $action): void
    {
        $this->register('GET', $path, $action);
    }

    /**
     * Register POST route
     */
    public function post(string $path, $action): void
    {
        $this->register('POST', $path, $action);
    }

    /**
     * Register PUT route
     */
    public function put(string $path, $action): void
    {
        $this->register('PUT', $path, $action);
    }

    /**
     * Register DELETE route
     */
    public function delete(string $path, $action): void
    {
        $this->register('DELETE', $path, $action);
    }

    /**
     * Register route
     */
    private function register(string $method, string $path, $action): void
    {
        // Normalize path
        $path = trim($path, '/');
        
        // Add group prefix
        if ($this->currentGroup) {
            $path = trim($this->currentGroup, '/') . '/' . $path;
        }
        
        $key = "{$method}:{$path}";
        
        $this->routes[$key] = [
            'method' => $method,
            'path' => $path,
            'action' => $action,
            'middleware' => $this->groupMiddleware,
        ];
    }

    /**
     * Route a request to controller action
     */
    public function route(Request $request): Response
    {
        $method = $request->getMethod();
        $path = trim(parse_url($request->getPath(), PHP_URL_PATH), '/');
        
        // Remove app path prefixes (handles subdirectories like /ccsi/)
        $path = preg_replace('#^ccsi/?#', '', $path);
        $path = preg_replace('#^public/?#', '', $path);
        
        // Remove index.php if present
        $path = preg_replace('#^index\.php/#', '', $path);
        
        // Try to match route
        $route = $this->matchRoute($method, $path);
        
        if (!$route) {
            return new Response("404 - Route not found: {$path}", 404);
        }
        
        // Execute action
        return $this->executeAction($route, $request);
    }

    /**
     * Match route to request
     */
    private function matchRoute(string $method, string $path): ?array
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            if ($this->pathMatches($route['path'], $path, $params)) {
                $this->routeParams = $params;
                return $route;
            }
        }
        
        return null;
    }

    /**
     * Check if route path matches request path
     */
    private function pathMatches(string $routePath, string $requestPath, &$params = []): bool
    {
        $params = [];
        
        // Exact match
        if ($routePath === $requestPath) {
            return true;
        }
        
        // Pattern match with parameters
        $pattern = preg_replace('/\{([a-z_]+)\}/', '([a-z0-9_-]+)', $routePath);
        $pattern = "/^" . str_replace('/', '\/', $pattern) . "$/i";
        
        if (preg_match($pattern, $requestPath, $matches)) {
            // Extract parameters
            preg_match_all('/\{([a-z_]+)\}/', $routePath, $paramNames);
            foreach ($paramNames[1] as $index => $name) {
                $params[$name] = $matches[$index + 1] ?? null;
            }
            return true;
        }
        
        return false;
    }

    /**
     * Execute controller action
     */
    private function executeAction(array $route, Request $request): Response
    {
        $action = $route['action'];
        
        if (is_string($action)) {
            // Format: "ControllerName@methodName"
            [$controller, $method] = explode('@', $action);
            
            $controllerClass = "App\\Controllers\\" . $controller;
            
            if (!class_exists($controllerClass)) {
                return new Response("Controller not found: {$controllerClass}", 404);
            }
            
            $instance = $this->container->make($controllerClass);
            
            if (!is_object($instance)) {
                return new Response("Controller could not be instantiated: {$controllerClass}", 500);
            }

            if (!method_exists($instance, $method)) {
                // Try case-insensitive check or check if it's really there
                $methods = get_class_methods($instance);
                $methodList = implode(', ', $methods);
                return new Response("Method '{$method}' not found in {$controllerClass}. Available methods: {$methodList}", 404);
            }
            
            // Pass request and route parameters
            return $instance->$method($request, $this->routeParams);
        }
        
        return new Response("Invalid action", 500);
    }
}
