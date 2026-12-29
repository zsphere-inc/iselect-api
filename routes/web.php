<?php

use Illuminate\Support\Facades\Route;

// Redirect visitors to /maintenance while the project is not live
Route::view('/maintenance', 'maintenance')->name('maintenance');

Route::get('/', function () {
    if (config('app.maintenance_mode', true)) {
        return redirect()->route('maintenance');
    }

    return view('welcome');
});
