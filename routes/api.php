<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\ModulController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/modul', [ModulController::class, 'index']);
Route::get('/modul/{id}', [ModulController::class, 'show']);
Route::get('/modul/{id}/file', [ModulController::class, 'file']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    Route::post('/modul', [ModulController::class, 'store']);
    Route::patch('/modul/{id}', [ModulController::class, 'update']);
    Route::delete('/modul/{id}', [ModulController::class, 'destroy']);

    Route::get('/mata-pelajaran', [MataPelajaranController::class, 'index']);
    Route::post('/mata-pelajaran', [MataPelajaranController::class, 'store']);
    Route::get('/mata-pelajaran/{id}', [MataPelajaranController::class, 'show']);
    Route::patch('/mata-pelajaran/{id}', [MataPelajaranController::class, 'update']);
    Route::delete('/mata-pelajaran/{id}', [MataPelajaranController::class, 'destroy']);
});
