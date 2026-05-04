<?php

namespace App\Models;

use App\Core\BaseModel;

class Partner extends BaseModel
{
    protected string $table = 'partners';
    protected array $fillable = ['name', 'logo_url', 'website_url', 'is_active', 'sort_order'];
}
