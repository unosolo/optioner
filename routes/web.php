<?php

use Illuminate\Support\Facades\Route;

// Catch-rest routes to serve the Vue SPA for any non-API path
Route::get('{any}', function () {
    return view('app');
})->where('any', '.*');
