<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/hello', function () {
    return 'Hello Laravel!';
});

Route::get('/about', function () {
    return 'Nama: Muhammad Ihsan Fadillah<br> NIM: 245150700111023'; 
});

Route::get('/home', [HomeController::class, 'index']);