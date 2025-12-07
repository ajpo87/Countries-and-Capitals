<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');



Route::get('/showdata', [App\Http\Controllers\MainController::class, 'showData']);
