<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessSproutGigsWebhook;
use App\Models\SproutGigsCredential;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SproutGigsWebhookController extends Controller
{
    public function __invoke(Request $request, string $tenantToken): JsonResponse
    {
        $credential = SproutGigsCredential::where('webhook_token', $tenantToken)->firstOrFail();
        $signature = (string) $request->header('X-Sproutgigs-Signature');
        $expected = 'sha256='.hash_hmac('sha256', $request->getContent(), (string) $credential->webhook_secret);

        abort_unless(hash_equals($expected, $signature), 401, 'Invalid webhook signature.');

        ProcessSproutGigsWebhook::dispatch($credential->user_id, $request->getContent());

        return response()->json(['ok' => true]);
    }
}
