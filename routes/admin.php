<?php

use App\Http\Controllers\Admin\AboutSettingsController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\LegacyAdminRedirectController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\SiteOverviewController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Middleware\IdentifySite;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->withoutMiddleware([IdentifySite::class])->group(function (): void {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->withoutMiddleware([IdentifySite::class])->group(function (): void {
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('sites', SiteController::class)->except(['show']);

        Route::get('leads', [LeadController::class, 'index'])->name('leads.index');
        Route::get('leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
        Route::put('leads/{lead}', [LeadController::class, 'update'])->name('leads.update');
        Route::delete('leads/{lead}', [LeadController::class, 'destroy'])->name('leads.destroy');

        Route::prefix('{siteSlug}')
            ->middleware('admin.site')
            ->name('site.')
            ->group(function (): void {
                Route::get('overview', SiteOverviewController::class)->name('overview');
                Route::get('about', [AboutSettingsController::class, 'edit'])->name('about.edit');
                Route::put('about', [AboutSettingsController::class, 'update'])->name('about.update');

                Route::resource('pages', PageController::class)->except(['show']);
                Route::resource('services', ServiceController::class)->except(['show']);
                Route::resource('team', TeamMemberController::class)->except(['show'])->parameters(['team' => 'team_member']);
                Route::resource('insights', ArticleController::class)->except(['show']);
                Route::resource('companies', CompanyController::class)->except(['show']);
                Route::resource('testimonials', TestimonialController::class)->except(['show']);
                Route::resource('faqs', FaqController::class)->except(['show']);

                Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
                Route::get('contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
                Route::put('contacts/{contact}', [ContactController::class, 'update'])->name('contacts.update');
                Route::delete('contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');
            });

        Route::get('pages', [LegacyAdminRedirectController::class, 'pages'])->name('pages.index');
        Route::get('services', [LegacyAdminRedirectController::class, 'services'])->name('services.index');
        Route::get('team-members', [LegacyAdminRedirectController::class, 'team'])->name('team-members.index');
        Route::get('articles', [LegacyAdminRedirectController::class, 'insights'])->name('articles.index');
        Route::get('companies', [LegacyAdminRedirectController::class, 'companies'])->name('companies.index');
        Route::get('testimonials', [LegacyAdminRedirectController::class, 'testimonials'])->name('testimonials.index');
        Route::get('faqs', [LegacyAdminRedirectController::class, 'faqs'])->name('faqs.index');
        Route::get('contacts', [LegacyAdminRedirectController::class, 'contacts'])->name('contacts.index');
        Route::get('settings', [LegacyAdminRedirectController::class, 'settings'])->name('settings.index');
    });
});
