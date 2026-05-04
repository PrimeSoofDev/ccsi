<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

/**
 * Child Model
 * 
 * Represents children in case management system
 */
class Child extends BaseModel
{
    use HasTimestamps;

    protected string $table = 'children';

    protected array $fillable = [
        'tenant_id',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'status',
        'profile_image_url',
    ];

    /**
     * Get child's cases
     */
    public function cases()
    {
        return ChildCase::where('child_id', '=', $this->id)->all();
    }

    /**
     * Get child age
     */
    public function getAge(): int
    {
        $birthDate = new \DateTime($this->date_of_birth);
        $today = new \DateTime();
        return $today->diff($birthDate)->y;
    }
}

/**
 * ChildCase Model
 */
class ChildCase extends BaseModel
{
    use HasTimestamps;

    protected string $table = 'child_cases';

    protected array $fillable = [
        'child_id',
        'staff_member_id',
        'case_type',
        'description',
        'status',
    ];

    /**
     * Get child
     */
    public function child()
    {
        return Child::find($this->child_id);
    }

    /**
     * Get assigned staff member
     */
    public function staffMember()
    {
        return User::find($this->staff_member_id);
    }
}
