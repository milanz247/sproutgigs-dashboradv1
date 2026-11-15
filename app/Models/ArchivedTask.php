<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['archived_job_id', 'sproutgigs_task_id', 'worker_id', 'status', 'payload', 'archived_screenshots'])]
class ArchivedTask extends Model
{
    protected function casts(): array
    {
        return ['payload' => 'array', 'archived_screenshots' => 'array'];
    }
}
