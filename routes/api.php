<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProgramController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AcadPortal API Routes
|--------------------------------------------------------------------------
| Base URL: http://127.0.0.1:8000/api
*/

// ── Public Routes (no auth required) ──────────────────────────────────────────
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// ── Protected Routes (requires Sanctum token) ─────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/me',     [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Programs - full CRUD
    Route::get('/programs',         [ProgramController::class, 'index']);
    Route::post('/programs',        [ProgramController::class, 'store']);
    Route::get('/programs/{id}',    [ProgramController::class, 'show']);
    Route::put('/programs/{id}',    [ProgramController::class, 'update']);
    Route::delete('/programs/{id}', [ProgramController::class, 'destroy']);

    // Subjects - full CRUD
    Route::get('/subjects',         [SubjectController::class, 'index']);
    Route::post('/subjects',        [SubjectController::class, 'store']);
    Route::get('/subjects/{id}',    [SubjectController::class, 'show']);
    Route::put('/subjects/{id}',    [SubjectController::class, 'update']);
    Route::delete('/subjects/{id}', [SubjectController::class, 'destroy']);
});
