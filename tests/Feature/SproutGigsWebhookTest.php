<?php

use App\Jobs\ProcessSproutGigsWebhook;
use App\Models\SproutGigsCredential;
use App\Models\User;
use Illuminate\Support\Facades\Queue;

it('accepts a signature calculated over the exact raw webhook body', function () {
    Queue::fake([ProcessSproutGigsWebhook::class]);
    $credential = SproutGigsCredential::create(['user_id' => User::factory()->create()->id, 'sg_user_id' => 'buyer-1', 'sg_api_secret' => 'api-secret', 'webhook_token' => '83a1f754-7417-4e4a-8d08-62c3571a9a9e', 'webhook_secret' => 'webhook-secret']);
    $body = '{"event_type":"tasks_submitted", "event_date":"2026-11-15T10:00:00Z", "event":[]}';
    $signature = 'sha256='.hash_hmac('sha256', $body, 'webhook-secret');

    $response = $this->call('POST', "/api/webhooks/sproutgigs/{$credential->webhook_token}", [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X_SPROUTGIGS_SIGNATURE' => $signature], $body);

    $response->assertOk()->assertJson(['ok' => true]);
    Queue::assertPushed(ProcessSproutGigsWebhook::class, fn (ProcessSproutGigsWebhook $job): bool => $job->rawBody === $body);
});

it('returns 401 when the webhook signature is invalid', function () {
    Queue::fake([ProcessSproutGigsWebhook::class]);
    $credential = SproutGigsCredential::create(['user_id' => User::factory()->create()->id, 'sg_user_id' => 'buyer-1', 'sg_api_secret' => 'api-secret', 'webhook_token' => '83a1f754-7417-4e4a-8d08-62c3571a9a9e', 'webhook_secret' => 'webhook-secret']);

    $response = $this->postJson("/api/webhooks/sproutgigs/{$credential->webhook_token}", ['event_type' => 'tasks_submitted'], ['X-Sproutgigs-Signature' => 'sha256=invalid']);

    $response->assertUnauthorized();
    Queue::assertNothingPushed();
});
