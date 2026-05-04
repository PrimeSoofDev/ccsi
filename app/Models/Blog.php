<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

class Blog extends BaseModel
{
    use HasTimestamps;
    protected string $table = 'blog_posts';
}
