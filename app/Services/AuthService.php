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
        if (!$this->check()) {
            return null;
        }

        return \App\Models\User::find($_SESSION['user_id']);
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
