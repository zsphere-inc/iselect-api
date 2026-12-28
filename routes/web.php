<?php

use Illuminate\Support\Facades\Route;

// Maintenance page view
Route::view('/maintenance', 'maintenance')->name('maintenance');

// Redirect visitors to /maintenance while the project is not live
Route::get('/', function () {
    if (env('APP_MAINTENANCE_MODE', true)) {
        return redirect()->route('maintenance');
    }

    return view('welcome');
});
