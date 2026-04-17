<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini tempat semua route web kamu
|
*/

// Halaman awal Laravel
Route::get('/', function () {
    return view('welcome');
});

// Route portfolio
Route::get('/portfolio', function () {
    return view('portfolio');
});