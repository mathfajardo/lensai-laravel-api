<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlanoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    // rotas para todos os usuarios

    // rota para apenas admin
    Route::middleware(['auth:sanctum', 'abilities:admin'])->group(function () {
        Route::get('/planos', [PlanoController::class, 'index']);
    });

    // rota apenas para user
    Route::middleware(['auth:sanctum', 'abilities:user'])->group(function () {
        //
    });
});

Route::post('/login', [AuthController::class, 'login']);
