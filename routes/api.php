<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutheController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FaculteController;
use App\Http\Controllers\ProvinceController;

Route::post('register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class,'logout']);

Route::apiResource('etudiants', EtudiantController::class);
Route::apiResource('provinces', ProvinceController::class);
Route::apiResource('facultes', FaculteController::class);

Route::get('auth/google', [AutheController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [AutheController::class, 'handleGoogleCallback']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class,'user']);
    Route::post('/logout', [AuthController::class,'logout']);
});