<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app' => 'StudentAPI',
        'message' => 'Use /api/students for the REST API endpoints.',
        'endpoints' => [
            'GET /api/students',
            'POST /api/students',
            'GET /api/students/{id}',
            'PUT /api/students/{id}',
            'DELETE /api/students/{id}',
        ],
    ]);
});

Route::get('/students', [StudentController::class, 'index']);
Route::post('/students', [StudentController::class, 'store']);
Route::get('/students/{id}', [StudentController::class, 'show']);
Route::put('/students/{id}', [StudentController::class, 'update']);
Route::delete('/students/{id}', [StudentController::class, 'destroy']);
