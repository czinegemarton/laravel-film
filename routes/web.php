<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;

// A régi index.php switch-jét váltja ki, csak nevesített útvonalakkal.
Route::get('/', [FilmController::class, 'index'])->name('films.index');

Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
Route::post('/films', [FilmController::class, 'store'])->name('films.store');

Route::get('/films/{id}/edit', [FilmController::class, 'edit'])->name('films.edit');
Route::post('/films/{id}', [FilmController::class, 'update'])->name('films.update');

Route::get('/films/{id}/delete', [FilmController::class, 'delete'])->name('films.delete');
Route::delete('/films/{id}', [FilmController::class, 'destroy'])->name('films.destroy');

Route::post('/rate', [FilmController::class, 'rate'])->name('films.rate');
