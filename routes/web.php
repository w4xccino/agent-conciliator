<?php

use App\Http\Controllers\PhotoUploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PhotoUploadController::class, 'create'])->name('home');
Route::post('photos', [PhotoUploadController::class, 'store'])->name('photos.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
