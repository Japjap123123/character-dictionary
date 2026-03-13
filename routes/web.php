<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;

Route::get('/', [CharacterController::class, 'index']);

Route::get('/characters', [CharacterController::class, 'index']);
Route::get('/characters/create', [CharacterController::class, 'create']);
Route::post('/characters/store', [CharacterController::class, 'store']);
Route::get('/characters/edit/{id}', [CharacterController::class, 'edit']);
Route::post('/characters/update/{id}', [CharacterController::class, 'update']);
Route::get('/characters/delete/{id}', [CharacterController::class, 'destroy']);