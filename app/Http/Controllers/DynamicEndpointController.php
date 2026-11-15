<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDynamicEndpointRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class DynamicEndpointController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('DynamicStudio/Index', ['endpoints' => request()->user()->dynamicEndpoints()->withCount('poolItems')->latest()->get()]);
    }

    public function store(StoreDynamicEndpointRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $endpoint = $request->user()->dynamicEndpoints()->create(['uuid' => Str::uuid(), ...$request->safe()->only(['name', 'steps', 'pcode_secret'])]);
            $poolItems = $request->input('pool_items', []);

            if (is_array($poolItems)) {
                foreach ($poolItems as $value) {
                    if (is_string($value)) {
                        $endpoint->poolItems()->create(['value' => $value]);
                    }
                }
            }
        });

        return back()->with('success', 'Dynamic endpoint created.');
    }
}
