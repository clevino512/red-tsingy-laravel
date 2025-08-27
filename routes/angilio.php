<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
   
});

Route::middleware(['guest:sanctum'])->group(function () {
   
});