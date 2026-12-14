<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\SiteController;
use App\Livewire\Admin\Dashboard;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/services', [SiteController::class, 'servicesIndex'])->name('services.index');
Route::get('/services/{slug}', [SiteController::class, 'serviceShow'])->name('services.show');
Route::permanentRedirect('/ai-studio', '/services/ai-financial-analytics');
Route::get('/industries', [SiteController::class, 'sectorsIndex'])->name('sectors.index');
// Start-ups stopped being an industry on 10 December 2026; it is now a block on the industries page.
Route::permanentRedirect('/industries/startups-moving-off-manual-books-png', '/industries');
// Professional practices became Professional services on 14 December 2026 (batch 15).
Route::permanentRedirect('/industries/professional-practices-consultancies-png', '/industries/professional-services-png');
Route::get('/industries/{slug}', [SiteController::class, 'sectorShow'])->name('sectors.show');
Route::get('/how-we-work', [SiteController::class, 'process'])->name('process');
Route::get('/insights', [SiteController::class, 'insightsIndex'])->name('insights.index');
Route::get('/insights/{slug}', [SiteController::class, 'insightShow'])->name('insights.show');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::view('/book-assessment', 'pages.book-assessment')->name('book-assessment');
Route::get('/thank-you', [SiteController::class, 'thankYou'])->name('thank-you');
Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy-policy');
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
