<?php

namespace App\Http\Controllers;

use App\Models\WebhookEvent;
use App\Services\SproutGigs\SproutGigsClient;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $credential = $request->user()->sproutGigsCredential;
        $client = $credential ? new SproutGigsClient($credential) : null;

        return Inertia::render('Dashboard', ['connected' => (bool) $client, 'balances' => $client?->get('users/get-balances.php'), 'jobs' => $client?->get('jobs/get-jobs.php', ['status' => 'running']), 'unrated' => $client?->get('jobs/get-jobs.php', ['unrated_tasks' => 1]), 'events' => WebhookEvent::where('user_id', $request->user()->id)->latest()->limit(10)->get()]);
    }
}
