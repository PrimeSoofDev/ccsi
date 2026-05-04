<?php

namespace App\Services;

class AuthService
{
    /**
     * Check if user is logged in
     */
    public function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Get current user
     */
    public function user()
    {
        return new class {
            public $id = 1;
            public function can($permission) { return true; }
        };
    }

    /**
     * Get current tenant
     */
    public function tenant()
    {
        return new class {
            public $id = 1;
            public $name = 'CCSI Main';
        };
    }
}
