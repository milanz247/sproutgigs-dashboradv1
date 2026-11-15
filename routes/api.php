<?php

use App\Http\Controllers\Api\DynamicInstructionsController;
use App\Http\Controllers\Api\SproutGigsWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('webhooks/sproutgigs/{tenantToken}', SproutGigsWebhookController::class)->middleware('throttle:120,1');
Route::get('dynamic/{endpointUuid}', DynamicInstructionsController::class)->middleware('throttle:120,1');
