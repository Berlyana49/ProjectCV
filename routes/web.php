<?php

use App\Http\Controllers\CvBuilderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cv/preview/{template}', [CvBuilderController::class, 'previewTemplate'])
    ->name('cv.preview');
