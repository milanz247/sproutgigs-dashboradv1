<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostSproutGigsJobRequest;
use App\Services\SproutGigs\SproutGigsClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SproutGigsJobController extends Controller
{
    private const ACTIONS = ['add-positions', 'edit-targeting', 'job-pause', 'job-resume', 'job-restart', 'job-stop', 'set-speed', 'set-ttr', 'set-daily-tasks-limit', 'set-hourly-tasks-limit', 'set-distribution', 'set-linked-jobs', 'set-allow-repeat-workers', 'get-predicted-position', 'feature-job', 'update-featured-job'];

    public function index(Request $request): Response
    {
        return Inertia::render('Jobs/Index', ['jobs' => $this->client($request)->get('jobs/get-jobs.php', $request->only(['page', 'status', 'unrated_tasks', 'order']))]);
    }

    public function create(Request $request): Response
    {
        $client = $this->client($request);

        return Inertia::render('Jobs/Create', ['categories' => $client->get('jobs/get-categories.php'), 'zones' => $client->get('jobs/get-zones.php'), 'lists' => $client->get('jobs/get-lists.php')]);
    }

    public function store(PostSproutGigsJobRequest $request): RedirectResponse|JsonResponse
    {
        $result = $this->client($request)->post('jobs/post-job.php', $request->validated());

        return $request->boolean('test') ? response()->json($result) : redirect()->route('jobs.index')->with('success', $result['message'] ?? 'Job created.');
    }

    public function show(Request $request, string $job): Response
    {
        $client = $this->client($request);

        return Inertia::render('Jobs/Show', ['job' => $client->get('jobs/get-job.php', ['job_id' => $job]), 'analytics' => $client->get('jobs/get-job-analytics.php', ['job_id' => $job]), 'feature' => $client->get('jobs/get-feature-status.php', ['job_id' => $job])]);
    }

    public function action(Request $request, string $job, string $action): RedirectResponse
    {
        abort_unless(in_array($action, self::ACTIONS, true), 404);
        $this->client($request)->post("jobs/{$action}.php", ['job_id' => $job, ...$request->except(['_token'])]);

        return back()->with('success', 'SproutGigs job updated.');
    }

    private function client(Request $request): SproutGigsClient
    {
        return new SproutGigsClient($request->user()->sproutGigsCredential()->firstOrFail());
    }
}
