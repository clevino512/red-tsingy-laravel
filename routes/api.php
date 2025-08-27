<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Google\GoogleController;
use App\Http\Controllers\Client\ClientController;
use App\Http\Controllers\PriceTicketController;
use App\Http\Controllers\ModeEntreeController;
use App\Http\Controllers\HebergementController;
use App\Http\Controllers\RoleController;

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

    Route::middleware(['role:client'])->group(function () {
        Route::post('/commande-tickets', [ClientController::class, 'createCommandeTickets']);
    });

    Route::middleware(['role:receptioniste'])->group(function () {
        Route::post('/price-tickets-store', [PriceTicketController::class, 'store']);
        Route::post('/mode-entrees-store', [ModeEntreeController::class, 'store']);
        Route::post('/hebergements-store', [HebergementController::class, 'store']);

        Route::get('/roles', [RoleController::class, 'index']);
        Route::post('/roles', [RoleController::class, 'store']);
        Route::delete('/roles/{id}', [RoleController::class, 'destroy']);
    });

    Route::get('/price-tickets', [PriceTicketController::class, 'index']);
    Route::get('/mode-entrees', [ModeEntreeController::class, 'index']);
    Route::get('/hebergements', [HebergementController::class, 'index']);
});


require __DIR__.'/auth.php';

require __DIR__.'/angilio.php';
