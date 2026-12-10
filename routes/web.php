<?php

use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TugasController::class, 'index']);
Route::post('/tugas', [TugasController::class, 'store']);
Route::post('/reset', [TugasController::class, 'reset']);
