<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;

Route::get('/kelas', [KelasController::class, 'index']);
Route::get('/kelas/lokasi', [KelasController::class, 'urutLokasi']);
Route::get('/kelas/wali-a', [KelasController::class, 'waliHurufA']);
Route::get('/kelas/jurusan-nama', [KelasController::class, 'urutJurusanNama']);
Route::get('/kelas/rpl', [KelasController::class, 'filterRPL']);
Route::get('/kelas/create', [KelasController::class, 'create']);
Route::post('/kelas', [KelasController::class, 'store']);
Route::get('/kelas/{id}/edit', [KelasController::class, 'edit']);
Route::patch('/kelas/{id}', [KelasController::class, 'update']);
Route::delete('/kelas/{id}', [KelasController::class, 'destroy']); 
Route::get('/rapot', [App\Http\Controllers\RapotController::class, 'index']);






