<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DynamicEndpointController;
use App\Http\Controllers\Settings\SproutGigsController as SettingsSproutGigsController;
use App\Http\Controllers\SproutGigsGigController;
use App\Http\Controllers\SproutGigsJobController;
use App\Http\Controllers\SproutGigsListController;
use App\Http\Controllers\SproutGigsTaskController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('jobs', [SproutGigsJobController::class, 'index'])->name('jobs.index');
    Route::get('jobs/create', [SproutGigsJobController::class, 'create'])->name('jobs.create');
    Route::post('jobs', [SproutGigsJobController::class, 'store'])->name('jobs.store');
    Route::get('jobs/{job}', [SproutGigsJobController::class, 'show'])->name('jobs.show');
    Route::post('jobs/{job}/actions/{action}', [SproutGigsJobController::class, 'action'])->name('jobs.action');
    Route::get('jobs/{job}/tasks', [SproutGigsTaskController::class, 'index'])->name('jobs.tasks.index');
    Route::post('jobs/{job}/tasks', [SproutGigsTaskController::class, 'store'])->name('jobs.tasks.store');
    Route::get('lists', [SproutGigsListController::class, 'index'])->name('lists.index');
    Route::post('lists/actions/{action}', [SproutGigsListController::class, 'action'])->name('lists.action');
    Route::get('gigs', [SproutGigsGigController::class, 'index'])->name('gigs.index');
    Route::get('dynamic-studio', [DynamicEndpointController::class, 'index'])->name('dynamic.index');
    Route::post('dynamic-studio', [DynamicEndpointController::class, 'store'])->name('dynamic.store');
    Route::get('settings/sproutgigs', [SettingsSproutGigsController::class, 'edit'])->name('sproutgigs.edit');
    Route::put('settings/sproutgigs', [SettingsSproutGigsController::class, 'update'])->name('sproutgigs.update');
    Route::post('settings/sproutgigs/webhook', [SettingsSproutGigsController::class, 'webhook'])->name('sproutgigs.webhook');
    Route::post('settings/sproutgigs/webhook/rotate', [SettingsSproutGigsController::class, 'rotateWebhookSecret'])->name('sproutgigs.webhook.rotate');
});

require __DIR__.'/settings.php';
