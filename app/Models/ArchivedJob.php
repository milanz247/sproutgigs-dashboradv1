<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'sproutgigs_job_id', 'status', 'job', 'analytics', 'synced_at'])]
class ArchivedJob extends Model
{
    protected function casts(): array
    {
        return ['job' => 'array', 'analytics' => 'array', 'synced_at' => 'datetime'];
    }
}
