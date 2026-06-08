<?php

use App\Http\Controllers\Api\FilmApiController;
use Illuminate\Support\Facades\Route;

// A régi api.php switch-jét váltja ki. Elérés: /api/films ...
Route::prefix('films')->group(function () {
    Route::get('/', [FilmApiController::class, 'index']);
    Route::post('/', [FilmApiController::class, 'store']);
    Route::get('/{id}', [FilmApiController::class, 'show']);
    Route::match(['put', 'patch'], '/{id}', [FilmApiController::class, 'update']);
    Route::delete('/{id}', [FilmApiController::class, 'destroy']);
    Route::post('/{id}/rate', [FilmApiController::class, 'rate']);
});
