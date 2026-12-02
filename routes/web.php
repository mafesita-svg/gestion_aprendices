<?php

use App\Http\Controllers\AprendizController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::get('/panel', [AuthController::class, 'panel'])->name('panel');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/aprendices/reporte', [AprendizController::class, 'reporte'])->name('aprendices.reporte');
    Route::resource('aprendices', AprendizController::class)
        ->parameters(['aprendices' => 'aprendiz'])
        ->except(['show']);
});