<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GameController;

Route::prefix('api')->group(function () {
    Route::get('/games', [GameController::class, 'index']);
    Route::get('/games/{id}', [GameController::class, 'show']);
    Route::post('/progress', [GameController::class, 'updateProgress']);
});
