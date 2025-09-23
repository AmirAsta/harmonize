<?php

use App\Http\Controllers\Radio\AuthController;
use App\Http\Controllers\Radio\RadioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::group(['prefix' => 'radio', 'as' => 'radio.'], function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [RadioController::class, 'dashboard'])->name('dashboard');
    Route::get('upload', [RadioController::class, 'uploadForm'])->name('uploadForm');
    Route::post('upload', [RadioController::class, 'uploadSong'])->name('upload');
});
