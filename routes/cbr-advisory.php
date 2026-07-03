<?php

use App\Http\Controllers\CBRAdvisory\AboutController;
use App\Http\Controllers\CBRAdvisory\BlogController;
use App\Http\Controllers\CBRAdvisory\ContactController;
use App\Http\Controllers\CBRAdvisory\HomeController;
use App\Http\Controllers\CBRAdvisory\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/services', ServiceController::class)->name('services');
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/blogs/{article}', [BlogController::class, 'show'])->name('blogs.show');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:forms');
Route::post('/lead', [\App\Http\Controllers\Site\LeadFormController::class, 'store'])->name('lead.store')->middleware('throttle:forms');
