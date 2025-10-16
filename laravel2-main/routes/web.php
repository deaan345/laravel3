<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EkskulController;
use App\Http\Controllers\GaleriController;

Route::get('/', function () {
    return view('index');
});
Route::get('/profil', function () {
    return view('profil');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/galeri', [GaleriController::class, 'index']);
Route::get('/ekstrakulikuler', [EkskulController::class, 'index']);