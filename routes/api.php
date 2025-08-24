<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Google\GoogleController;

Route::get('/auth/google/redirect', [GoogleController::class, 'googleRedirect'])
    ->middleware('guest:sanctum')
    ->name('googleRedirect');

Route::get('/auth/google/callback', [GoogleController::class, 'googleConnexion'])
    ->middleware('guest:sanctum')
    ->name('googleConnexion');

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

require __DIR__.'/auth.php';
