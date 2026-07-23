<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Docs
Route::get('/docs', function () {
    return view('docs');
})->name('docs');

// Playground
Route::get('/playground', function () {
    return view('playground');
})->name('playground');

// Theme Builder
Route::get('/builder', function () {
    return view('builder');
})->name('builder');

// Pages
// Public pages
Route::controller(PageController::class)->group(function () {
    Route::get('/services', 'services')->name('services');
    Route::get('/doctors', 'doctors')->name('doctors');
    Route::get('/departments', 'departments')->name('departments');
    Route::get('/contact', 'contact')->name('contact');
});

// Admin
Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('pages.admin.dashboard');
    })->name('admin.dashboard');
});

