<?php

use App\Http\Controllers\UserProfileController;
use Illuminate\Http\Request;
use App\Http\Controllers\CvBuilderController;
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

// Login per role
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $role = $request->input('role', 'registered_user');

    return match ($role) {
        'super_admin' => redirect('/dashboard/super-admin'),
        'registered_user' => redirect('/dashboard/user'),
        default => redirect('/cv/public-demo'),
    };
});

// Dashboard Super Administrator
Route::get('/dashboard/super-admin', function () {
    return view('dashboards.super-admin');
})->name('dashboard.super-admin');

// Dashboard Registered User
Route::get('/dashboard/user', function () {
    return view('dashboards.registered-user');
})->name('dashboard.user');

// Halaman Public Visitor
Route::get('/cv/{slug}', function (string $slug) {
    return view('cv.public-visitor', ['slug' => $slug]);
})->name('cv.public');

Route::get('/cv/preview/{template}', [CvBuilderController::class, 'previewTemplate'])
    ->name('cv.preview');
