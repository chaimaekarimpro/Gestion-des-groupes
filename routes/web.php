<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroupeController;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/', [GroupeController::class, 'index'])->name('accueil');
Route::match(['get', 'post'], '/valider', [GroupeController::class, 'valider'])->name('validation');
Route::get('/groupe/{grp}/{nom}', [GroupeController::class, 'afficher'])->name('groupe');