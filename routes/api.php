<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/auth/request-otp', [AuthController::class, 'requestOTP']);
Route::post('/auth/verify-otp', [AuthController::class, 'verifyOTP']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/auth/set-password', [AuthController::class, 'setPassword']);

    Route::apiResource('tasks', TaskController::class);

    Route::post('/imports', [\App\Http\Controllers\ImportController::class, 'store']);
    Route::get('/imports', [\App\Http\Controllers\ImportController::class, 'index']);
    Route::get('/imports/{import}', [\App\Http\Controllers\ImportController::class, 'show']);
});
