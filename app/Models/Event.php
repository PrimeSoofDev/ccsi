<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

class Event extends BaseModel
{
    use HasTimestamps;
    protected string $table = 'events';
}
