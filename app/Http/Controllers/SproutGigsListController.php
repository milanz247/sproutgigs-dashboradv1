<?php

namespace App\Http\Controllers;

use App\Services\SproutGigs\SproutGigsClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SproutGigsListController extends Controller
{
    public function index(Request $request): Response
    {
        $client = $this->client($request);

        return Inertia::render('Lists/Index', ['lists' => $client->get('jobs/get-lists.php'), 'publicLists' => $client->get('lists/get-public-lists.php')]);
    }

    public function action(Request $request, string $action): RedirectResponse
    {
        abort_unless(in_array($action, ['add-workers', 'block-workers', 'unblock-workers'], true), 404);
        $this->client($request)->post("lists/{$action}.php", $request->validate(['list_id' => ['nullable', 'integer'], 'workers' => ['required', 'array'], 'workers.*' => ['string']]));

        return back()->with('success', 'Worker list updated.');
    }

    private function client(Request $request): SproutGigsClient
    {
        return new SproutGigsClient($request->user()->sproutGigsCredential()->firstOrFail());
    }
}
