<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/hola', function () {
    return 'Hola Mundo';
});

Route::get('/tasks', [TaskController::class, 'index']);        // GET ALL
Route::get('/tasks/{id}', [TaskController::class, 'show']);    // GET BY ID
Route::post('/tasks', [TaskController::class, 'store']);       // CREATE (POST)
Route::put('/tasks/{id}', [TaskController::class, 'update']);  // UPDATE (PUT) ← ¡ESTA TE FALTA!
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']); // DELETE