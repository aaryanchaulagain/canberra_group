<?php

use App\Http\Controllers\CanberraAccount\AboutController;
use App\Http\Controllers\CanberraAccount\BusinessFormController;
use App\Http\Controllers\CanberraAccount\CompaniesController;
use App\Http\Controllers\CanberraAccount\ContactController;
use App\Http\Controllers\CanberraAccount\HomeController;
use App\Http\Controllers\CanberraAccount\InsightsController;
use App\Http\Controllers\CanberraAccount\ServiceController;
use App\Http\Controllers\CanberraAccount\TaxReturnFormController;
use App\Http\Controllers\CanberraAccount\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/team', [TeamController::class, 'index'])->name('team');
Route::get('/team/{member}', [TeamController::class, 'show'])->name('team.show');
Route::get('/insights', [InsightsController::class, 'index'])->name('insights');
Route::get('/insights/{article}', [InsightsController::class, 'show'])->name('insights.show');
Route::get('/companies', [CompaniesController::class, 'index'])->name('companies');
Route::get('/companies/{company}', [CompaniesController::class, 'show'])->name('companies.show');
Route::get('/tax-return-form', TaxReturnFormController::class)->name('tax-return-form');
Route::get('/business-form', BusinessFormController::class)->name('business-form');
Route::get('/articles', fn () => redirect(site_url('/insights')))->name('articles.index');
Route::get('/articles/{article}', fn (string $article) => redirect(site_url('/insights/'.$article)))->name('articles.show');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:forms');
Route::post('/lead', [\App\Http\Controllers\Site\LeadFormController::class, 'store'])->name('lead.store')->middleware('throttle:forms');
