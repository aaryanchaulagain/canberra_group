<?php

use App\Http\Controllers\CBRHomeLoan\AboutController;
use App\Http\Controllers\CBRHomeLoan\ApplyController;
use App\Http\Controllers\CBRHomeLoan\BlogController;
use App\Http\Controllers\CBRHomeLoan\CalculatorController;
use App\Http\Controllers\CBRHomeLoan\ContactController;
use App\Http\Controllers\CBRHomeLoan\FaqController;
use App\Http\Controllers\CBRHomeLoan\HomeController;
use App\Http\Controllers\CBRHomeLoan\LegalController;
use App\Http\Controllers\CBRHomeLoan\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/calculators', [CalculatorController::class, 'index'])->name('calculators');
Route::get('/calculators/borrowing-power', [CalculatorController::class, 'borrowingPower'])->name('calculators.borrowing-power');
Route::get('/calculators/loan-repayment', [CalculatorController::class, 'loanRepayment'])->name('calculators.loan-repayment');
Route::get('/calculators/refinance-savings', [CalculatorController::class, 'refinanceSavings'])->name('calculators.refinance-savings');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/blogs/{article}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/faqs', FaqController::class)->name('faqs');
Route::get('/loans', fn () => redirect(site_url('/services')))->name('loans');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:forms');
Route::post('/apply', [ApplyController::class, 'store'])->name('apply.store')->middleware('throttle:forms');
Route::post('/lead', [\App\Http\Controllers\Site\LeadFormController::class, 'store'])->name('lead.store')->middleware('throttle:forms');
Route::get('/privacy-policy', [LegalController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms', [LegalController::class, 'terms'])->name('terms');
Route::get('/credit-guide', [LegalController::class, 'creditGuide'])->name('credit-guide');
Route::get('/complaints', [LegalController::class, 'complaints'])->name('complaints');
