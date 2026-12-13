<?php

use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TugasController::class, 'index']);
Route::post('/tugas', [TugasController::class, 'store']);
Route::post('/tugas/{id}/selesai', [TugasController::class, 'selesai'])->whereNumber('id');
Route::post('/tugas/{id}/batal', [TugasController::class, 'batal'])->whereNumber('id');
Route::post('/tugas/{id}/langkah', [TugasController::class, 'tambahLangkah'])->whereNumber('id');
Route::post('/tugas/{id}/langkah/{n}/centang', [TugasController::class, 'centang'])
    ->whereNumber(['id', 'n']);
Route::post('/reset', [TugasController::class, 'reset']);
