<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\AboutController;
use App\Http\Controllers\Api\Admin\ContactController;
use App\Http\Controllers\Api\Admin\GalleryController;
use App\Http\Controllers\Api\Admin\NewsController;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::prefix('admin')->group(function () {
        // News CRUD
        Route::apiResource('news', NewsController::class);

        // Gallery CRUD
        Route::apiResource('gallery', GalleryController::class);

        // About (read & update/upsert)
        Route::get('/about', [AboutController::class, 'show']);
        Route::match(['put', 'post'], '/about', [AboutController::class, 'update']);

        // Contact / Pesan Masuk (read & delete)
        Route::get('/contacts', [ContactController::class, 'index']);
        Route::get('/contacts/{contact}', [ContactController::class, 'show']);
        Route::delete('/contacts/{contact}', [ContactController::class, 'destroy']);
    });
});
