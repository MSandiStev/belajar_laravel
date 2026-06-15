<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\MahasiswaController;

Route::resource('/post', PostController::class);
Route::resource('/mahasiswa', MahasiswaController::class);

Route::get('/', function () {
    return view('welcome');
});