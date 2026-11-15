<?php

namespace App\Jobs;

use App\Models\ArchivedJob;
use App\Models\SproutGigsCredential;
use App\Services\SproutGigs\SproutGigsClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ArchiveSproutGigsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $userId, public string $jobId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $credential = SproutGigsCredential::where('user_id', $this->userId)->firstOrFail();
        $client = new SproutGigsClient($credential);
        $job = $client->get('jobs/get-job.php', ['job_id' => $this->jobId]);
        $analytics = $client->get('jobs/get-job-analytics.php', ['job_id' => $this->jobId]);
        ArchivedJob::updateOrCreate(['user_id' => $this->userId, 'sproutgigs_job_id' => $this->jobId], ['status' => $job['status'], 'job' => $job, 'analytics' => $analytics, 'synced_at' => now()]);
    }
}
