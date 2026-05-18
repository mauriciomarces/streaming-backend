<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoritoController;
use App\Http\Controllers\VerMasTardeController;

// ── DASHBOARD ─────────────────────────────────────────────────────────────────
Route::get('stats', [DashboardController::class, 'stats']);

// ── HISTORIAL CRUD ────────────────────────────────────────────────────────────
Route::prefix('historial')->group(function () {
    Route::post('/',                             [HistorialController::class, 'store']);
    Route::get('/usuario/{id_usuario}',          [HistorialController::class, 'getByUser']);
    Route::get('/usuario/{id_usuario}/ui',       [HistorialController::class, 'getByUserUI']);
    Route::get('/{id}',                          [HistorialController::class, 'show']);
    Route::put('/{id}',                          [HistorialController::class, 'update']);
    Route::delete('/{id}',                       [HistorialController::class, 'destroy']);
});

// ── RUTAS SEMÁNTICAS ──────────────────────────────────────────────────────────
Route::get('/users/{id}/historial',              [HistorialController::class, 'getByUser']);
Route::get('/users/{id}/historial/ui',           [HistorialController::class, 'getByUserUI']);
Route::get('/historial/{id}/with-content',       [HistorialController::class, 'showWithContent']);

// ── FAVORITOS CRUD ────────────────────────────────────────────────────────────
Route::prefix('favoritos')->group(function () {
    Route::post('/',                                                 [FavoritoController::class, 'store']);
    Route::get('/perfil/{id_perfil}',                                [FavoritoController::class, 'getByProfile']);
    Route::delete('/perfil/{id_perfil}/contenido/{id_contenido}',    [FavoritoController::class, 'destroy']);
});

// ── VER MÁS TARDE CRUD ────────────────────────────────────────────────────────
Route::prefix('ver-mas-tarde')->group(function () {
    Route::post('/',                                                 [VerMasTardeController::class, 'store']);
    Route::get('/perfil/{id_perfil}',                                [VerMasTardeController::class, 'getByProfile']);
    Route::delete('/perfil/{id_perfil}/contenido/{id_contenido}',    [VerMasTardeController::class, 'destroy']);
});
