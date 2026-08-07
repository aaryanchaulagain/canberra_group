<?php

use App\Http\Controllers\CBRAdvisory\AboutController;
use App\Http\Controllers\CBRAdvisory\BlogController;
use App\Http\Controllers\CBRAdvisory\ContactController;
use App\Http\Controllers\CBRAdvisory\HomeController;
use App\Http\Controllers\CBRAdvisory\IndustriesController;
use App\Http\Controllers\CBRAdvisory\QuoteController;
use App\Http\Controllers\CBRAdvisory\ServiceController;
use App\Http\Controllers\CBRAdvisory\TeamController;
use App\Http\Controllers\CBRAdvisory\WhyChooseUsController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/industries', IndustriesController::class)->name('industries');
Route::get('/why-choose-us', WhyChooseUsController::class)->name('why-choose-us');
Route::get('/resources', [BlogController::class, 'index'])->name('resources');
Route::get('/resources/{article}', [BlogController::class, 'show'])->name('resources.show');
Route::get('/blogs', fn () => redirect(site_route('resources'), 301))->name('blogs');
Route::get('/blogs/{article}', fn (string $article) => redirect(site_route('resources.show', ['article' => $article]), 301))->name('blogs.show');
Route::get('/team', TeamController::class)->name('team');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:forms');
Route::get('/quote', [QuoteController::class, 'create'])->name('quote');
Route::post('/quote', [QuoteController::class, 'store'])->name('quote.store')->middleware('throttle:forms');
Route::post('/lead', [\App\Http\Controllers\Site\LeadFormController::class, 'store'])->name('lead.store')->middleware('throttle:forms');
Route::view('/privacy-policy', 'cbr-advisory.legal.privacy-policy')->name('privacy-policy');
Route::view('/terms', 'cbr-advisory.legal.terms')->name('terms');
Route::view('/disclaimer', 'cbr-advisory.legal.disclaimer')->name('disclaimer');
