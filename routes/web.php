<?php

use Illuminate\Support\Facades\Route;

// Catch-all route - SPA için
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
