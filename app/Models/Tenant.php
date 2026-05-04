<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

class Tenant extends BaseModel
{
    use HasTimestamps;
    protected string $table = 'tenants';

    protected array $fillable = ['name', 'logo_url', 'favicon_url', 'settings', 'is_active'];
}
