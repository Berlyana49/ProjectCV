<?php

use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('master-portfolio')->name('master-portfolio.')->group(function () {
    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/photo', [UserProfileController::class, 'photo'])->name('profile.photo');
    Route::delete('/profile/photo', [UserProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
});
