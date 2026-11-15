<?php

namespace App\Http\Controllers;

use App\Http\Requests\RateSproutGigsTasksRequest;
use App\Services\SproutGigs\SproutGigsClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SproutGigsTaskController extends Controller
{
    public function index(Request $request, string $job): Response
    {
        $client = new SproutGigsClient($request->user()->sproutGigsCredential()->firstOrFail());

        return Inertia::render('Jobs/Tasks', ['jobId' => $job, 'unrated' => $client->get('jobs/get-unrated-tasks.php', ['job_id' => $job]), 'rated' => $client->get('jobs/get-rated-tasks.php', ['job_id' => $job])]);
    }

    public function store(RateSproutGigsTasksRequest $request, string $job): RedirectResponse
    {
        (new SproutGigsClient($request->user()->sproutGigsCredential()->firstOrFail()))->post('jobs/rate-multiple-tasks.php', [...$request->validated(), 'job_id' => $job]);

        return back()->with('success', 'Tasks rated.');
    }
}
