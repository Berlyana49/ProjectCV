<?php

use App\Http\Controllers\ActivityHistoryController;
use App\Http\Controllers\CvBuilderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentLibraryController;
use App\Http\Controllers\PortfolioItemController;
use App\Http\Controllers\PortofolioAttachmentController;
use App\Http\Controllers\PublicCvController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserProfileController;
use App\Models\User;
use App\Support\MasterPortfolioCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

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

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => $validated['password'],
        'role' => 'user',
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('dashboard.user');
})->name('register.post');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
        'role' => ['required', 'in:super_admin,user'],
    ]);

    $role = $credentials['role'];

    if (! Auth::attempt([
        'email' => $credentials['email'],
        'password' => $credentials['password'],
    ], $request->boolean('remember'))) {
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password tidak sesuai.']);
    }

    $user = $request->user();
    if ((string) $user->role !== $role) {
        Auth::logout();

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Akun ini tidak memiliki role yang dipilih.']);
    }

    $request->session()->regenerate();

    return redirect()->intended(match ($role) {
        'super_admin' => route('dashboard.super-admin'),
        'user' => route('dashboard.user'),
    });
})->name('login.post');

// Redirect /dashboard ke dashboard utama sesuai role (default: dashboard user)
Route::get('/dashboard', function (Request $request) {
    if ((string) $request->user()?->role === 'super_admin') {
        return redirect()->route('dashboard.super-admin');
    }

    return redirect()->route('dashboard.user');
})->name('dashboard');

// Dashboard Super Administrator
Route::get('/dashboard/super-admin', [DashboardController::class, 'superAdmin'])
    ->name('dashboard.super-admin');

// Dashboard Registered User
Route::get('/dashboard/user', [DashboardController::class, 'registeredUser'])
    ->name('dashboard.user');

// CV Builder: My CVs, Templates & Builder (didaftarkan sebelum /cv/{slug} agar tidak tertangkap route publik)
Route::get('/cv/my-cvs', [CvBuilderController::class, 'myCvs'])->name('cv.my-cvs');
Route::get('/cv/templates', [CvBuilderController::class, 'templates'])->name('cv.templates');
Route::get('/cv/builder', [CvBuilderController::class, 'builder'])->name('cv.builder');

// Halaman Public Visitor & Published CV
Route::get('/cv/public/{slug}/pdf', [PublicCvController::class, 'downloadPdf'])
    ->name('cv.public.pdf');
Route::get('/cv/preview/{template}', [CvBuilderController::class, 'previewTemplate'])
    ->name('cv.preview');
Route::get('/p/{slug}', [PublicCvController::class, 'show'])
    ->name('cv.public.short');
Route::get('/cv/{slug}', [PublicCvController::class, 'show'])
    ->name('cv.public');

// Document Library
Route::get('/document-library', [DocumentLibraryController::class, 'index'])
    ->name('document-library.index');
Route::post('/document-library', [DocumentLibraryController::class, 'store'])
    ->name('document-library.store');

// Activity History & Audit Log
Route::get('/activity-history', [ActivityHistoryController::class, 'index'])
    ->name('activity-history.index');
Route::get('/activity-history/export-csv', [ActivityHistoryController::class, 'exportCsv'])
    ->name('activity-history.export');

// Pengaturan Akun & Preferensi
Route::get('/settings', [SettingsController::class, 'index'])
    ->name('settings.index');
Route::put('/settings', [SettingsController::class, 'update'])
    ->name('settings.update');
Route::put('/settings/password', [SettingsController::class, 'updatePassword'])
    ->name('settings.password.update');
Route::get('/settings/backup-export', [SettingsController::class, 'exportBackup'])
    ->name('settings.backup.export');
Route::post('/settings/backup-restore', [SettingsController::class, 'restoreBackup'])
    ->name('settings.backup.restore');

Route::middleware('auth')->group(function () {
    Route::get('/cv/{cv}/download-pdf', [CvBuilderController::class, 'downloadPdf'])
        ->whereNumber('cv')
        ->name('cv.download-pdf');
});
