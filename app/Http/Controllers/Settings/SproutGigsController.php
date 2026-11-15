<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSproutGigsCredentialRequest;
use App\Models\SproutGigsCredential;
use App\Services\SproutGigs\SproutGigsClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SproutGigsController extends Controller
{
    public function edit(): Response
    {
        $credential = request()->user()->sproutGigsCredential;

        return Inertia::render('settings/SproutGigs', ['credential' => $credential?->only(['sg_user_id', 'webhook_token', 'last_verified_at', 'status', 'telegram_chat_id']), 'webhookUrl' => $credential ? url("/api/webhooks/sproutgigs/{$credential->webhook_token}") : null]);
    }

    public function update(StoreSproutGigsCredentialRequest $request): RedirectResponse
    {
        $existingCredential = $request->user()->sproutGigsCredential()->first();
        $credential = SproutGigsCredential::updateOrCreate(['user_id' => $request->user()->id], [...$request->validated(), 'webhook_token' => $existingCredential ? $existingCredential->webhook_token : Str::uuid(), 'status' => 'unverified']);

        try {
            (new SproutGigsClient($credential))->get('users/get-balances.php');
            $credential->update(['status' => 'active', 'last_verified_at' => now()]);
        } catch (\Throwable $exception) {
            $credential->update(['status' => 'invalid']);

            return back()->withErrors(['sg_api_secret' => $exception->getMessage()]);
        }

        return back()->with('success', 'SproutGigs connection verified.');
    }

    public function webhook(): RedirectResponse
    {
        $credential = request()->user()->sproutGigsCredential()->firstOrFail();
        $client = new SproutGigsClient($credential);
        $existing = $client->get('webhooks/get-webhook.php');
        $expectedUrl = url("/api/webhooks/sproutgigs/{$credential->webhook_token}");

        if (($existing['url'] ?? null) && $existing['url'] !== $expectedUrl && ! request()->boolean('confirm_overwrite')) {
            return back()->withErrors(['webhook' => 'SproutGigs allows one webhook URL. Confirm overwrite to replace the existing subscription.']);
        }

        $result = $client->post('webhooks/set-webhook.php', ['url' => $expectedUrl, 'events' => ['job_status_changed', 'tasks_submitted', 'featured_job_ended', 'transaction_created']]);
        $credential->update(['webhook_secret' => $result['secret']]);

        return back()->with('success', 'Webhook configured.');
    }

    public function rotateWebhookSecret(): RedirectResponse
    {
        $credential = request()->user()->sproutGigsCredential()->firstOrFail();
        $result = (new SproutGigsClient($credential))->post('webhooks/rotate-webhook-secret.php');
        $credential->update(['webhook_secret' => $result['secret']]);

        return back()->with('success', 'Webhook secret rotated.');
    }
}
