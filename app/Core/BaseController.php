<?php

namespace App\Core;

/**
 * Base Controller Class
 * 
 * All controllers inherit from this class
 * Provides common functionality:
 * - View rendering
 * - Redirects
 * - Responses
 * - Validation
 * - Authentication checks
 */
abstract class BaseController
{
    protected ?Request $request = null;
    protected array $routeParams = [];

    /**
     * Constructor
     */
    public function __construct()
    {
        // Can inject services here via dependency injection
    }

    /**
     * Render view with data
     */
    protected function view(string $path, array $data = []): Response
    {
        $viewPath = VIEWS_PATH . '/' . str_replace('.', '/', $path) . '.php';
        
        if (!file_exists($viewPath)) {
            throw new \Exception("View not found: {$path}");
        }
        
        // Extract data to variables
        extract($data);
        
        // Buffer output
        ob_start();
        include $viewPath;
        $content = ob_get_clean();
        
        return new Response($content, 200);
    }

    /**
     * Return JSON response
     */
    protected function json($data, int $status = 200): Response
    {
        $response = new Response(json_encode($data), $status);
        $response->setHeader('Content-Type', 'application/json');
        return $response;
    }

    /**
     * Return redirect response
     */
    protected function redirect(string $path, int $status = 302): Response
    {
        $response = new Response('', $status);
        $response->setHeader('Location', url($path));
        return $response;
    }

    /**
     * Validate request data
     */
    protected function validate(array $rules): bool
    {
        // TODO: Implement validation using Validator class
        return true;
    }

    /**
     * Check user authentication
     */
    protected function requireAuth(): void
    {
        if (!auth()->check()) {
            $this->flash('error', 'Please log in to access this page.');
            $this->redirect('login')->send();
            exit;
        }
    }

    /**
     * Check user permission
     */
    protected function authorize(string $permission): void
    {
        if (!auth()->user()->can($permission)) {
            abort(403);
        }
    }

    /**
     * Get route parameter
     */
    protected function param(string $key, $default = null)
    {
        return $this->routeParams[$key] ?? $default;
    }

    /**
     * Get request input
     */
    protected function input(string $key, $default = null)
    {
        return $this->request->input($key, $default);
    }

    /**
     * Flash message to session
     */
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'][$type][] = $message;
    }
}
