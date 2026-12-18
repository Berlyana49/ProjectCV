<?php

use App\Http\Controllers\CvBuilderController;
use App\Http\Controllers\PortfolioItemController;
use App\Http\Controllers\PortofolioAttachmentController;
use App\Http\Controllers\UserProfileController;
use App\Support\MasterPortfolioCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('master-portfolio')->name('master-portfolio.')->group(function () {
    Route::get('/', fn () => redirect()->route('master-portfolio.category', ['category' => 'education']))
        ->name('index');

    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/photo', [UserProfileController::class, 'photo'])->name('profile.photo');
    Route::delete('/profile/photo', [UserProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');

    Route::post('/items', [PortfolioItemController::class, 'store'])->name('items.store');
    Route::put('/items/{portofolioItem}', [PortfolioItemController::class, 'update'])->name('items.update');
    Route::patch('/items/{portofolioItem}/archive', [PortfolioItemController::class, 'toggleArchive'])->name('items.archive');
    Route::patch('/items/{portofolioItem}/featured', [PortfolioItemController::class, 'toggleFeatured'])->name('items.featured');
    Route::delete('/items/{portofolioItem}', [PortfolioItemController::class, 'destroy'])->name('items.destroy');

    Route::get('/attachments/{attachment}', [PortofolioAttachmentController::class, 'show'])->name('attachments.show');
    Route::patch('/attachments/{attachment}/visibility', [PortofolioAttachmentController::class, 'toggleVisibility'])->name('attachments.visibility');
    Route::delete('/attachments/{attachment}', [PortofolioAttachmentController::class, 'destroy'])->name('attachments.destroy');

    Route::get('/{category}', [PortfolioItemController::class, 'index'])
        ->whereIn('category', MasterPortfolioCatalog::activeItemSlugs())
        ->name('category');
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

Route::middleware('auth')->group(function () {
    Route::get('/cv/{cv}/download-pdf', [CvBuilderController::class, 'downloadPdf'])
        ->whereNumber('cv')
        ->name('cv.download-pdf');
});