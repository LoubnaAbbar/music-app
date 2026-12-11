<?php

use App\Http\Controllers\Api\PlaylistController;
use App\Http\Middleware\CheckApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// TD : playlists de l'utilisateur, protégées par la clé API
Route::get('/playlists', [PlaylistController::class, 'index'])->middleware(CheckApiKey::class);