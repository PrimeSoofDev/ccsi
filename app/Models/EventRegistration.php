<?php

namespace App\Models;

use App\Core\BaseModel;
use App\Traits\HasTimestamps;

class EventRegistration extends BaseModel
{
    use HasTimestamps;
    protected string $table = 'event_registrations';
    protected array $fillable = ['event_id', 'user_id', 'status', 'notes', 'registered_at'];
    
    protected bool $timestamps = false; // We use registered_at manually or via traits
}
