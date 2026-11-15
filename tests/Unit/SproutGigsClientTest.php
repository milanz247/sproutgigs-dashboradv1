<?php

use App\Models\SproutGigsCredential;
use App\Services\SproutGigs\Exceptions\SproutGigsException;
use App\Services\SproutGigs\SproutGigsClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

uses(TestCase::class);

it('surfaces an error returned with HTTP 200', function () {
    Http::preventStrayRequests();
    Http::fake(['https://sproutgigs.com/api/jobs/job-pause.php' => Http::response(['ok' => false, 'message' => 'You cannot run jobs. Please contact support.'])]);
    Cache::forget('sproutgigs:last-request-at');
    $credential = new SproutGigsCredential(['sg_user_id' => 'buyer-1', 'sg_api_secret' => 'secret']);

    (new SproutGigsClient($credential))->post('jobs/job-pause.php', ['job_id' => 'job-1']);
})->throws(SproutGigsException::class, 'You cannot run jobs. Please contact support.');

it('sends gig lookups as GET requests with a JSON body and basic auth', function () {
    Http::preventStrayRequests();
    Http::fake(['https://sproutgigs.com/api/gigs/get-gig.php' => Http::response(['id' => 'gig-1'])]);
    Cache::forget('sproutgigs:last-request-at');
    $credential = new SproutGigsCredential(['sg_user_id' => 'buyer-1', 'sg_api_secret' => 'secret']);

    $result = (new SproutGigsClient($credential))->get('gigs/get-gig.php', ['gig_id' => 'gig-1']);

    expect($result['id'])->toBe('gig-1');
    Http::assertSent(fn ($request): bool => $request->method() === 'GET' && $request['gig_id'] === 'gig-1' && $request->hasHeader('Authorization', 'Basic '.base64_encode('buyer-1:secret')));
});
