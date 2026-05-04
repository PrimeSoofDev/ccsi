<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

class Volunteer extends BaseModel
{
    use HasTimestamps;
    protected string $table = 'volunteers';
}
