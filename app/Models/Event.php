<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

class Event extends BaseModel
{
    use HasTimestamps;
    protected string $table = 'events';

    protected array $fillable = [
        'tenant_id',
        'name',
        'slug',
        'description',
        'start_date',
        'end_date',
        'location',
        'capacity',
        'event_type',
        'status',
        'featured_image_url',
        'video_url'
    ];
}
