<?php

use App\Http\Controllers\BusinessController;
use App\Http\Controllers\BusinessRequestController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\GovernorateController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/'.array_key_first(config('locales.supported')));
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', fn () => response("User-agent: *\nDisallow: /admin\n\nSitemap: ".route('sitemap')."\n")->header('Content-Type', 'text/plain'));

Route::get('/admin/language/{language}', function (string $language) {
    session(['admin_locale' => $language]);

    return back(fallback: '/admin');
})->whereIn('language', config('locales.admin'))->name('admin.language');

Route::prefix('{locale}')
    ->whereIn('locale', array_keys(config('locales.supported')))
    ->middleware(SetLocale::class)
    ->group(function () {
        Route::get('/', HomeController::class)->name('home');
        Route::get('/map', MapController::class)->name('map');

        Route::get('/governorates', [GovernorateController::class, 'index'])->name('governorates.index');
        Route::get('/governorates/{governorate}', [GovernorateController::class, 'show'])->name('governorates.show');

        Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
        Route::get('/destinations/{destination}', [DestinationController::class, 'show'])->name('destinations.show');
        Route::get('/destinations/{destination}/directions', [DestinationController::class, 'directions'])->name('destinations.directions');

        Route::get('/experiences', [ExperienceController::class, 'index'])->name('experiences.index');
        Route::get('/experiences/{experience}', [ExperienceController::class, 'show'])->name('experiences.show');

        Route::get('/businesses', [BusinessController::class, 'index'])->name('businesses.index');
        Route::get('/businesses/new', [BusinessRequestController::class, 'create'])->name('businesses.create');
        Route::post('/businesses/new', [BusinessRequestController::class, 'store'])->middleware('throttle:5,10')->name('businesses.store');
        Route::get('/businesses/{business}', [BusinessController::class, 'show'])->name('businesses.show');
        Route::get('/businesses/{business}/directions', [BusinessController::class, 'directions'])->name('businesses.directions');

        // Registration and sign-in for visitors are not here yet; these only need somebody to be signed in.
        Route::middleware(['auth', 'throttle:20,1'])->group(function () {
            Route::post('/{kind}/{slug}/reviews', [ReviewController::class, 'store'])->whereIn('kind', ['destinations', 'businesses'])->name('reviews.store');
            Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
            Route::post('/{kind}/{slug}/files', [ContributionController::class, 'store'])->whereIn('kind', ['destinations', 'businesses'])->name('contributions.store');
            Route::delete('/files/{contribution}', [ContributionController::class, 'destroy'])->name('contributions.destroy');
        });
        Route::post('/{kind}/{key}/report', ReportController::class)
            ->whereIn('kind', ['destinations', 'businesses', 'reviews', 'files'])
            ->middleware('throttle:5,1')
            ->name('report');

        Route::view('/about', 'about')->name('about');
        Route::get('/contact', [ContactController::class, 'create'])->name('contact');
        Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
    });

Route::fallback(fn () => abort(404))->middleware(SetLocale::class);
