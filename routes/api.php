<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\PlanoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    // rotas para todos os usuarios

    // rota para apenas admin
    Route::middleware(['auth:sanctum', 'abilities:admin'])->group(function () {
        Route::get('/planos', [PlanoController::class, 'index']);
        Route::get('/planos/{plano}', [PlanoController::class, 'show']);
        Route::post('/planos', [PlanoController::class, 'store']);
        Route::put('/planos/{plano}', [PlanoController::class, 'update']);
        Route::delete('/planos/{plano}', [PlanoController::class, 'destroy']);

        Route::get('/empresas', [EmpresaController::class, 'index']);
        Route::get('/empresas/{empresa}', [EmpresaController::class, 'show']);
        Route::post('/empresas', [EmpresaController::class, 'store']);
        Route::put('/empresas/{empresa}', [EmpresaController::class, 'update']);
        Route::delete('/empresas/{empresa}', [EmpresaController::class, 'destroy']);
    });

    // rota apenas para user
    Route::middleware(['auth:sanctum', 'abilities:user'])->group(function () {
        //
    });
});

Route::post('/login', [AuthController::class, 'login']);
