<?php

namespace App\Services\SproutGigs;

use App\Models\SproutGigsCredential;
use App\Services\SproutGigs\Exceptions\SproutGigsBatchException;
use App\Services\SproutGigs\Exceptions\SproutGigsException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;

class SproutGigsClient
{
    public const ENDPOINTS = [
        'users/get-balances.php', 'wallet/get-usdc-address.php', 'profiles/get-profile.php',
        'jobs/get-categories.php', 'jobs/get-zones.php', 'jobs/get-lists.php', 'jobs/post-job.php',
        'jobs/get-jobs.php', 'jobs/get-job.php', 'jobs/add-positions.php', 'jobs/edit-targeting.php',
        'jobs/job-pause.php', 'jobs/job-resume.php', 'jobs/job-restart.php', 'jobs/job-stop.php',
        'jobs/set-speed.php', 'jobs/set-ttr.php', 'jobs/set-daily-tasks-limit.php', 'jobs/set-hourly-tasks-limit.php',
        'jobs/set-distribution.php', 'jobs/set-linked-jobs.php', 'jobs/set-allow-repeat-workers.php',
        'jobs/get-predicted-position.php', 'jobs/feature-job.php', 'jobs/get-feature-status.php',
        'jobs/update-featured-job.php', 'jobs/get-job-analytics.php', 'jobs/get-unrated-tasks.php',
        'jobs/get-rated-tasks.php', 'jobs/rate-single-task.php', 'jobs/rate-multiple-tasks.php',
        'lists/get-public-lists.php', 'lists/add-workers.php', 'lists/block-workers.php', 'lists/unblock-workers.php',
        'gigs/get-categories.php', 'gigs/get-gigs.php', 'gigs/get-gig.php', 'gigs/get-gig-reviews.php',
        'gigs/get-gig-public-questions.php', 'webhooks/get-webhook.php', 'webhooks/set-webhook.php',
        'webhooks/rotate-webhook-secret.php', 'webhooks/delete-webhook.php',
    ];

    public const GET_JSON_ENDPOINTS = ['gigs/get-gig.php', 'gigs/get-gigs.php', 'gigs/get-gig-public-questions.php', 'gigs/get-gig-reviews.php', 'lists/get-public-lists.php'];

    public function __construct(private readonly SproutGigsCredential $credential) {}

    /** @param array<string, mixed> $payload
     * @return array<string, mixed>|list<mixed>
     */
    public function get(string $endpoint, array $payload = []): array
    {
        return $this->request('GET', $endpoint, $payload);
    }

    /** @param array<string, mixed> $payload
     * @return array<string, mixed>|list<mixed>
     */
    public function post(string $endpoint, array $payload = []): array
    {
        return $this->request('POST', $endpoint, $payload);
    }

    /** @param array<string, mixed> $payload
     * @return array<string, mixed>|list<mixed>
     */
    public function request(string $method, string $endpoint, array $payload = []): array
    {
        $this->guardEndpoint($endpoint);

        return Cache::lock('sproutgigs:request-lock', 30)->block(30, function () use ($method, $endpoint, $payload): array {
            $this->waitForSpacing();
            $response = $this->send($method, $endpoint, $payload);

            if ($response->status() === 429) {
                Sleep::for(10)->seconds();
                $response = $this->send($method, $endpoint, $payload);
            }

            Cache::put('sproutgigs:last-request-at', microtime(true), 60);

            return $this->decode($response, $endpoint);
        });
    }

    /** @param array<string, mixed> $payload */
    private function send(string $method, string $endpoint, array $payload): Response
    {
        $url = rtrim((string) config('services.sproutgigs.base_url'), '/').'/'.$endpoint;

        if ($method === 'GET' && in_array($endpoint, self::GET_JSON_ENDPOINTS, true)) {
            return $this->pendingRequest()->send('GET', $url, ['json' => $payload]);
        }

        return $method === 'GET'
            ? $this->pendingRequest()->get($url, $payload)
            : $this->pendingRequest()->send($method, $url, ['json' => $payload]);
    }

    private function pendingRequest(): PendingRequest
    {
        return Http::acceptJson()->asJson()
            ->withBasicAuth($this->credential->sg_user_id, $this->credential->sg_api_secret)
            ->connectTimeout(10)->timeout(30);
    }

    private function waitForSpacing(): void
    {
        $lastRequestAt = (float) Cache::get('sproutgigs:last-request-at', 0);
        $remaining = (int) max(0, 1_050_000 - ((microtime(true) - $lastRequestAt) * 1_000_000));

        if ($remaining > 0) {
            Sleep::for($remaining)->microseconds();
        }
    }

    /** @return array<string, mixed>|list<mixed> */
    private function decode(Response $response, string $endpoint): array
    {
        if ($response->status() === 429) {
            throw new SproutGigsException('SproutGigs rate limit exceeded after retry.', 429);
        }

        if (! $response->successful()) {
            throw new SproutGigsException("SproutGigs returned HTTP {$response->status()}.", $response->status());
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new SproutGigsException('SproutGigs returned an invalid JSON response.');
        }

        if (($data['ok'] ?? null) === false) {
            throw new SproutGigsException((string) ($data['message'] ?? 'Unknown SproutGigs error.'));
        }

        if ($endpoint === 'jobs/rate-multiple-tasks.php') {
            $failed = array_values(array_filter($data['tasks'] ?? [], fn (array $task): bool => ($task['ok'] ?? false) === false));

            if ($failed !== []) {
                throw new SproutGigsBatchException($failed, $data);
            }
        }

        return $data;
    }

    private function guardEndpoint(string $endpoint): void
    {
        if (! in_array($endpoint, self::ENDPOINTS, true)) {
            throw new SproutGigsException('Unsupported SproutGigs endpoint.');
        }
    }
}
