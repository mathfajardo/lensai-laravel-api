<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\PlanoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    // rotas para todos os usuarios
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/verifica-token', [AuthController::class, 'verifica_token']);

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

        Route::get('/users', [UserController::class, 'index']);
        Route::get('/users/{user}', [UserController::class, 'show']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);

        Route::get('/dashboard/total-clientes', [DashboardAdminController::class, 'totalClientes']);
    });

    // rota apenas para user
    Route::middleware(['auth:sanctum', 'abilities:user'])->group(function () {
        //
    });
});

Route::post('/login', [AuthController::class, 'login']);
