<?php

use App\Http\Controllers\TrackController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\ApiKeyController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Page publique : tout le monde peut voir les musiques
Route::get('/tracks', [TrackController::class, 'index'])->name('tracks.index');

// Il faut être connecté pour tout ce qui est ici
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

        Route::resource('playlists', PlaylistController::class);
    Route::resource('api-keys', ApiKeyController::class)->except(['create', 'show']);
    // Et en plus il faut être admin pour tout ce qui est ici
    Route::middleware(IsAdmin::class)->group(function () {
        Route::get('/tracks/create', [TrackController::class, 'create'])->name('tracks.create');
        Route::post('/tracks', [TrackController::class, 'store'])->name('tracks.store');
        Route::get('/tracks/{track:uuid}/edit', [TrackController::class, 'edit'])->name('tracks.edit');
        Route::put('/tracks/{track:uuid}', [TrackController::class, 'update'])->name('tracks.update');
        Route::delete('/tracks/{track:uuid}', [TrackController::class, 'destroy'])->name('tracks.destroy');
    });
});