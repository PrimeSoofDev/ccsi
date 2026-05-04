<?php

/**
 * Global helper functions for CCSI
 */

if (!function_exists('view')) {
    /**
     * Helper to render a view
     */
    function view($view, $data = []) {
        extract($data);
        ob_start();
        include VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';
        return ob_get_clean();
    }
}

if (!function_exists('url')) {
    /**
     * Helper to generate a URL
     */
    function url($path = '') {
        // If it's already an external URL, return it as is
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        
        // Calculate the base directory of the project
        $scriptName = $_SERVER['SCRIPT_NAME']; // e.g., /ccsi/public/index.php
        $base = dirname($scriptName); // e.g., /ccsi/public
        
        // If the path already contains /public/ and the base also does, we might have a double public.
        // But the most robust way is to just use the base as it is.
        $base = rtrim($base, '/\\');
        
        // Ensure that if we are linking to a public asset, we don't duplicate 'public'
        if (str_starts_with(ltrim($path, '/'), 'public/') && str_ends_with($base, '/public')) {
            $base = str_replace('/public', '', $base);
        }

        return $protocol . '://' . $host . $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('env')) {
    /**
     * Helper to get environment variables
     */
    function env($key, $default = null) {
        return $_ENV[$key] ?? $default;
    }
}
if (!function_exists('app')) {
    /**
     * Get application instance or service from container
     */
    function app($service = null) {
        $app = \App\Core\Application::getInstance();
        if ($service) {
            return $app->container()->make($service);
        }
        return $app;
    }
}

if (!function_exists('config')) {
    /**
     * Get configuration value
     */
    function config($key, $default = null) {
        $config = app()->container()->get('config');
        $parts = explode('.', $key);
        
        foreach ($parts as $part) {
            if (!isset($config[$part])) {
                return $default;
            }
            $config = $config[$part];
        }
        
        return $config;
    }
}

if (!function_exists('auth')) {
    /**
     * Get auth service
     */
    function auth() {
        return app('auth');
    }
}

if (!function_exists('abort')) {
    /**
     * Abort request with status code
     */
    function abort($status = 404, $message = '') {
        throw new \Exception($message, $status);
    }
}
if (!function_exists('validator')) {
    /**
     * Helper for basic validation
     */
    function validator($rules, $data) {
        return new class($rules, $data) {
            private $rules;
            private $data;
            public function __construct($rules, $data) {
                $this->rules = $rules;
                $this->data = $data;
            }
            public function passes() {
                foreach ($this->rules as $field => $rule) {
                    if (str_contains($rule, 'required') && empty($this->data[$field])) {
                        return false;
                    }
                }
                return true;
            }
        };
    }
}

if (!function_exists('str_starts_with')) {
    function str_starts_with($haystack, $needle) {
        return (string)$needle !== '' && strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}

if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack, $needle) {
        return $needle !== '' && substr($haystack, -strlen($needle)) === $needle;
    }
}
