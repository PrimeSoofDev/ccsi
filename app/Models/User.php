<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasRoles;
use App\Traits\HasTimestamps;
use App\Traits\SoftDeletes;

/**
 * User Model
 * 
 * Represents NGO users:
 * - Admin
 * - Staff
 * - Donor
 * - Volunteer
 */
class User extends BaseModel
{
    use HasRoles, HasTimestamps, SoftDeletes;

    protected string $table = 'users';

    protected array $fillable = [
        'tenant_id',
        'email',
        'password_hash',
        'first_name',
        'last_name',
        'phone',
        'avatar_url',
        'address',
        'is_active',
        'role',
    ];

    protected array $hidden = [
        'password_hash',
    ];

    /**
     * Get user roles
     */
    public function roles()
    {
        // TODO: Implement relationship
        return [];
    }

    /**
     * Check if user can perform action
     */
    public function can(string $permission): bool
    {
        // TODO: Implement RBAC check
        return true;
    }

    /**
     * Get user profile
     */
    public function getProfile(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'avatar' => $this->avatar_url,
        ];
    }
}
