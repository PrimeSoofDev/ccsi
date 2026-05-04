<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

class PageSection extends BaseModel
{
    use HasTimestamps;
    protected string $table = 'page_sections';

    protected array $fillable = [
        'page_id', 'section_key', 'title', 'subtitle', 'content', 
        'image_url', 'video_url', 'button_text', 'button_link', 
        'display_order', 'styles', 'is_active'
    ];
}
