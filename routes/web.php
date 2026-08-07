<?php

use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Support\SiteRouteRegistrar;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');

require __DIR__.'/auth.php';

app(SiteRouteRegistrar::class)->register();

/*
| Legacy Advisory path aliases (path-mode / dual-mode local access).
| New public path prefix is asset-finance.
*/
Route::middleware('web')->group(function (): void {
    Route::redirect('/advisory', '/asset-finance', 301);
    Route::get('/advisory/{path}', function (string $path) {
        return redirect('/asset-finance/'.$path, 301);
    })->where('path', '.*');
});
