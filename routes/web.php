<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EkstrakurikulerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EkstrakurikulerController::class, 'landing'])->name('landing');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/ekskul/export-pdf', [EkstrakurikulerController::class, 'exportPdf'])->name('ekskul.export-pdf');
    Route::resource('ekskul', EkstrakurikulerController::class);
});
