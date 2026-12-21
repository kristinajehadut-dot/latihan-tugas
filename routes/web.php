<?php

use App\Http\Controllers\Mahasiswacontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', [Mahasiswacontroller::class, 'index']);
Route::get('/mahasiswa/create', [Mahasiswacontroller::class, 'create']);
Route::post('/mahasiswa', [Mahasiswacontroller::class, 'store']);
Route::get('/mahasiswa/{id}/edit', [Mahasiswacontroller::class, 'edit']);
Route::put('/mahasiswa/update/{id}', [Mahasiswacontroller::class, 'update']);
Route::get('/delete/{id}', [Mahasiswacontroller::class, 'destroy']);