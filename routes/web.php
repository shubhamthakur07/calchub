<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Homepages (US/Global default & UK-localized)
Route::get('/', [PageController::class, 'home'])->defaults('region', 'US')->name('home');
Route::get('/uk', [PageController::class, 'home'])->defaults('region', 'UK')->name('uk.home');

// Calculator Routes (US/Global)
Route::get('/calculators/{slug}', [PageController::class, 'calculator'])
    ->defaults('region', 'US')
    ->where('slug', '[a-z0-9\-]+')
    ->name('calculator.show');

// Calculator Routes (UK-localized)
Route::get('/uk/calculators/{slug}', [PageController::class, 'calculator'])
    ->defaults('region', 'UK')
    ->where('slug', '[a-z0-9\-]+')
    ->name('uk.calculator.show');

// Editorial Guides Hub (In-depth educational articles & worked examples)
Route::get('/guides', [PageController::class, 'guides'])->name('guides.index');
Route::get('/guides/{slug}', [PageController::class, 'guide'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('guides.show');

// Required Trust & Editorial Pages
Route::get('/about', [PageController::class, 'staticPage'])->defaults('page', 'about')->name('about');
Route::get('/contact', [PageController::class, 'staticPage'])->defaults('page', 'contact')->name('contact');
Route::get('/privacy-policy', [PageController::class, 'staticPage'])->defaults('page', 'privacy-policy')->name('privacy');
Route::get('/terms', [PageController::class, 'staticPage'])->defaults('page', 'terms')->name('terms');
Route::get('/disclaimer', [PageController::class, 'staticPage'])->defaults('page', 'disclaimer')->name('disclaimer');

// SEO Discovery Routes
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');
