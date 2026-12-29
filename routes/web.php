<?php

use App\Http\Controllers\PhotoboothController;
use Illuminate\Support\Facades\Route;

// Halaman utama Photobooth
Route::get('/', [PhotoboothController::class, 'index'])->name('photobooth.index');

// Endpoint API untuk menyimpan hasil jepretan foto
Route::post('/save-photo', [PhotoboothController::class, 'store'])->name('photobooth.save');

// Endpoint akses foto langsung (mendukung lingkungan tanpa symlink storage aktif)
Route::get('/storage/photos/{filename}', [PhotoboothController::class, 'show'])->name('photobooth.show');
