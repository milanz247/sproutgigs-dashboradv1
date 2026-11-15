<?php

namespace App\Jobs;

use App\Models\DynamicPoolItem;
use App\Models\WebhookEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessSproutGigsWebhook implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $userId, public string $rawBody)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        /** @var array{event_type: string, event_date?: string, event?: list<array{task_ids?: list<string>}>} $payload */
        $payload = json_decode($this->rawBody, true, flags: JSON_THROW_ON_ERROR);
        $event = WebhookEvent::create(['user_id' => $this->userId, 'event_type' => $payload['event_type'], 'event_date' => $payload['event_date'] ?? null, 'payload' => $payload]);

        if ($payload['event_type'] === 'tasks_submitted') {
            $taskIds = [];
            foreach ($payload['event'] ?? [] as $item) {
                $taskIds = [...$taskIds, ...($item['task_ids'] ?? [])];
            }
            ArchiveProofScreenshots::dispatch($this->userId, $taskIds);
        }

        if (in_array($payload['event_type'], ['job_status_changed', 'tasks_submitted'], true)) {
            $taskIds = [];
            foreach ($payload['event'] ?? [] as $item) {
                $taskIds = [...$taskIds, ...($item['task_ids'] ?? [])];
            }
            DynamicPoolItem::whereIn('task_id', $taskIds)->update(['consumed_at' => now()]);
        }

        $event->update(['processed_at' => now()]);
    }
}
