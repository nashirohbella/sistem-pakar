<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiagnosaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EdukasiController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/diagnosa', [DiagnosaController::class, 'index'])->name('diagnosa.index');
Route::post('/diagnosa', [DiagnosaController::class, 'proses'])->name('diagnosa.proses');

Route::get('/edukasi', [EdukasiController::class, 'index'])->name('edukasi.index');