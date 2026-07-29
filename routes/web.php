<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ViewController;

// Home
Route::get('/', [ViewController::class, 'home'])->name('home');

// Docs
Route::get('/docs', [ViewController::class, 'docs'])->name('docs');

// Playground
Route::get('/playground', [ViewController::class, 'playground'])->name('playground');

// Theme Builder
Route::get('/builder', [ViewController::class, 'builder'])->name('builder');

// Pages
Route::controller(PageController::class)->group(function () {
    Route::get('/services', 'services')->name('services');
    Route::get('/doctors', 'doctors')->name('doctors');
    Route::get('/departments', 'departments')->name('departments');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/pricing', 'pricing')->name('pricing');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/blog', 'blog')->name('blog');
    Route::get('/profile', 'profile')->name('profile');
    Route::get('/changelog', 'changelog')->name('changelog');
    Route::get('/gallery', 'gallery')->name('gallery');
});

// Component Library
Route::get('/components', [ViewController::class, 'components'])->name('components');

// Component Demo
Route::get('/components-demo', [ViewController::class, 'componentsDemo'])->name('components-demo');

// Example Pages
Route::get('/examples', [ViewController::class, 'examples'])->name('examples');

// Color Explorer
Route::get('/colors', [ViewController::class, 'colors'])->name('colors');

// CSS Utilities Reference
Route::get('/css-utilities', [ViewController::class, 'cssUtilities'])->name('css-utilities');

// CSS Components (raw CSS class approach like DaisyUI)
Route::get('/css-components', [ViewController::class, 'cssComponents'])->name('css-components');

// Admin
Route::prefix('admin')->group(function () {
    Route::get('/', [ViewController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/analytics', [ViewController::class, 'adminAnalytics'])->name('admin.analytics');
    Route::get('/users', [ViewController::class, 'adminUsers'])->name('admin.users');
    Route::get('/settings', [ViewController::class, 'adminSettings'])->name('admin.settings');
});

// Tables
Route::get('/tables', [ViewController::class, 'tables'])->name('tables');

// Sitemap
Route::get('/sitemap', [ViewController::class, 'sitemap'])->name('sitemap');

// Route Status — shows all registered routes and cache status
Route::get('/routes-status', [ViewController::class, 'routesStatus'])->name('routes-status');

// Layout Patterns — inspired by Figma resource library
Route::get('/layouts', [ViewController::class, 'layouts'])->name('layouts');

// Layout Components — reusable Blade layout components (all 30)
Route::get('/layout-components', [ViewController::class, 'layoutComponents'])->name('layout-components');

// Mobile-First Responsive Patterns — comprehensive responsive patterns guide
Route::get('/responsive-patterns', [ViewController::class, 'responsivePatterns'])->name('responsive-patterns');

// CSS Architecture Guide — comprehensive CSS organization & layout guide
Route::get('/guide', [ViewController::class, 'guide'])->name('guide');

// Practical Usage Guide — skeletons, component composition, real-world patterns
Route::get('/usage-guide', [ViewController::class, 'usageGuide'])->name('usage-guide');
