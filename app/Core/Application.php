<?php

namespace App\Core;

use App\Core\Router;
use App\Core\Container;
use App\Middleware\Middleware;
use App\Services\AuthService;
use App\Services\DonationService;
use App\Services\NotificationService;
use App\Services\FileUploadService;

/**
 * Application Bootstrap Class
 * 
 * Core application lifecycle:
 * 1. Load configuration
 * 2. Register services
 * 3. Load middleware
 * 4. Route request
 * 5. Execute controller action
 * 6. Return response
 */
class Application
{
    private static $instance;
    private Container $container;
    private Router $router;
    private array $middleware = [];
    private $response;

    public function __construct()
    {
        self::$instance = $this;
        $this->container = new Container();
        $this->router = new Router($this->container);
        
        // Register core services
        $this->registerServices();
        
        // Load routes after registering services but before running
        $this->container->singleton(Router::class, $this->router);
        $this->router->loadRoutes();
        
        // Load middleware pipeline
        $this->loadMiddleware();
    }

    /**
     * Register core application services
     */
    private function registerServices(): void
    {
        // Load configuration
        $config = $this->loadConfig();
        $this->container->bind('config', $config);
        
        // Database connection
        $this->container->singleton('db', function () {
            $dbConfig = config('database');
            $default = $dbConfig['default'];
            return new Database($dbConfig['connections'][$default]);
        });
        
        // Services
        $this->container->singleton('auth', AuthService::class);
        $this->container->singleton('donation', DonationService::class);
        $this->container->singleton('notification', NotificationService::class);
        $this->container->singleton('file', FileUploadService::class);
        
        // Add more service registrations here
    }

    /**
     * Load middleware stack
     */
    private function loadMiddleware(): void
    {
        $this->middleware = [
            \App\Middleware\LoggingMiddleware::class,
            \App\Middleware\CsrfMiddleware::class,
            \App\Middleware\TenantMiddleware::class,
            \App\Middleware\AuthMiddleware::class,
            \App\Middleware\RoleMiddleware::class,
        ];
    }

    /**
     * Run the application
     */
    public function run(): void
    {
        try {
            // Get current request
            $request = $this->getRequest();
            
            // Process through middleware pipeline
            $response = $this->processMiddleware($request);
            
            // Send response
            $this->sendResponse($response);
        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Get current HTTP request
     */
    private function getRequest(): Request
    {
        return new Request(
            $_SERVER['REQUEST_METHOD'],
            $_SERVER['REQUEST_URI'],
            $_GET,
            $_POST,
            $_FILES,
            $_COOKIE,
            $_SERVER
        );
    }

    /**
     * Process request through middleware pipeline
     */
    private function processMiddleware(Request $request): Response
    {
        $response = null;
        
        foreach ($this->middleware as $middlewareClass) {
            $middleware = $this->container->make($middlewareClass);
            
            if (method_exists($middleware, 'handle')) {
                $response = $middleware->handle($request);
                
                // If middleware returns response, stop pipeline
                if ($response instanceof Response) {
                    return $response;
                }
            }
        }
        
        // Route the request
        return $this->router->route($request);
    }

    /**
     * Send HTTP response to client
     */
    private function sendResponse(Response $response): void
    {
        // Set status code
        http_response_code($response->getStatusCode());
        
        // Set headers
        foreach ($response->getHeaders() as $name => $value) {
            header("{$name}: {$value}");
        }
        
        // Output body
        echo $response->getBody();
    }

    /**
     * Handle application exceptions
     */
    private function handleException(\Exception $e): void
    {
        $status = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
        
        if (env('APP_DEBUG')) {
            // Development: show detailed error
            $this->sendResponse(new Response(
                view('errors/debug', ['exception' => $e]),
                $status
            ));
        } else {
            // Production: show generic error
            $this->sendResponse(new Response(
                view('errors/error', ['status' => $status]),
                $status
            ));
        }
    }

    /**
     * Load configuration files
     */
    private function loadConfig(): array
    {
        $config = [];
        $configPath = CONFIG_PATH;
        
        foreach (glob($configPath . '/*.php') as $file) {
            $key = basename($file, '.php');
            $config[$key] = require $file;
        }
        
        return $config;
    }

    /**
     * Get DI container
     */
    public function container(): Container
    {
        return $this->container;
    }

    /**
     * Get Application instance
     */
    public static function getInstance(): self
    {
        return self::$instance;
    }
}
