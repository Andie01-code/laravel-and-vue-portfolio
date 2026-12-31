<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/contact', ContactController::class)
    ->middleware('throttle:5,1')
    ->name('contact.send');
