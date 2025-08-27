<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Google\GoogleController;
use App\Http\Controllers\Client\ClientController;

Route::get('/auth/google/redirect', [GoogleController::class, 'googleRedirect'])
    ->middleware('guest:sanctum')
    ->name('googleRedirect');

Route::get('/auth/google/callback', [GoogleController::class, 'googleConnexion'])
    ->middleware('guest:sanctum')
    ->name('googleConnexion');

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/commande-tickets', [ClientController::class, 'createCommandeTickets']);

    Route::post('/price-tickets', [PriceTicketController::class, 'store']);
    Route::get('/price-tickets', [PriceTicketController::class, 'index']);

    Route::post('/mode-entrees', [ModeEntreeController::class, 'store']);
    Route::get('/mode-entrees', [ModeEntreeController::class, 'index']);
});

require __DIR__.'/auth.php';

require __DIR__.'/angilio.php';
