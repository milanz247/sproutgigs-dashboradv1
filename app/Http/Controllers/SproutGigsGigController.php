<?php

namespace App\Http\Controllers;

use App\Services\SproutGigs\SproutGigsClient;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SproutGigsGigController extends Controller
{
    public function index(Request $request): Response
    {
        $client = new SproutGigsClient($request->user()->sproutGigsCredential()->firstOrFail());

        return Inertia::render('Gigs/Index', ['categories' => $client->get('gigs/get-categories.php'), 'gigs' => $client->get('gigs/get-gigs.php', $request->only(['search_term', 'category_id', 'page', 'order']))]);
    }
}
