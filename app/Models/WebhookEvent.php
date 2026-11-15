<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'event_type', 'event_date', 'payload', 'processed_at'])]
class WebhookEvent extends Model
{
    protected function casts(): array
    {
        return ['event_date' => 'datetime', 'payload' => 'array', 'processed_at' => 'datetime'];
    }
}
