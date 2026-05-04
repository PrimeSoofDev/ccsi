<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

class Program extends BaseModel
{
    use HasTimestamps;
    protected string $table = 'programs';
}
