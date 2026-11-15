<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** @property string $value */
#[Fillable(['dynamic_endpoint_id', 'value', 'task_id', 'reserved_at', 'consumed_at'])]
class DynamicPoolItem extends Model
{
    protected function casts(): array
    {
        return ['reserved_at' => 'datetime', 'consumed_at' => 'datetime'];
    }
}
