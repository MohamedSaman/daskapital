<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\SiteController;
use App\Livewire\Admin\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/services', [SiteController::class, 'servicesIndex'])->name('services.index');
Route::get('/services/{slug}', [SiteController::class, 'serviceShow'])->name('services.show');
Route::get('/ai-studio', [SiteController::class, 'aiStudio'])->name('ai-studio');
Route::get('/industries', [SiteController::class, 'sectorsIndex'])->name('sectors.index');
Route::get('/industries/{slug}', [SiteController::class, 'sectorShow'])->name('sectors.show');
Route::get('/how-we-work', [SiteController::class, 'process'])->name('process');
Route::get('/insights', [SiteController::class, 'insightsIndex'])->name('insights.index');
Route::get('/insights/{slug}', [SiteController::class, 'insightShow'])->name('insights.show');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', Dashboard::class)->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});
