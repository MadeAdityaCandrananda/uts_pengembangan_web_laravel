<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DummyDataController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\DashboardController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// CRUD Mahasiswa & Dosen
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('dosen', DosenController::class);

// Dummy data routes
Route::get('/dummy/mahasiswa', [DummyDataController::class, 'mahasiswa'])->name('dummy.mahasiswa');
Route::get('/dummy/dosen', [DummyDataController::class, 'dosen'])->name('dummy.dosen');
