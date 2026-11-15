<?php

namespace App\Jobs;

use App\Models\ArchivedTask;
use App\Models\SproutGigsCredential;
use App\Services\SproutGigs\SproutGigsClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ArchiveProofScreenshots implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    /** @param list<string> $taskIds */
    public function __construct(public int $userId, public array $taskIds = [])
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $credential = SproutGigsCredential::where('user_id', $this->userId)->firstOrFail();
        $tasks = (new SproutGigsClient($credential))->get('jobs/get-unrated-tasks.php', ['task_ids' => implode(',', $this->taskIds)])['tasks'] ?? [];

        foreach ($tasks as $task) {
            $screenshots = [];
            foreach ($task['proofs'] ?? [] as $proof) {
                $url = $proof['screenshot'] ?? $proof['url'] ?? null;
                if (is_string($url) && str_starts_with($url, 'https://')) {
                    $path = "sproutgigs/proofs/{$this->userId}/{$task['id']}/".hash('sha256', $url).'.jpg';
                    $response = Http::timeout(20)->get($url);
                    if ($response->successful()) {
                        Storage::put($path, $response->body());
                        $screenshots[] = $path;
                    }
                }
            }
            ArchivedTask::updateOrCreate(['sproutgigs_task_id' => $task['id']], ['worker_id' => $task['worker_id'] ?? null, 'payload' => $task, 'archived_screenshots' => $screenshots]);
        }
    }
}
