<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DestinationController;
use App\Http\Controllers\Api\ExperienceController;
use App\Http\Controllers\Api\GovernorateController;
use App\Http\Middleware\SetApiLocale;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->middleware(['throttle:60,1', SetApiLocale::class])->group(function () {
    Route::get('/governorates', GovernorateController::class)->name('governorates');
    Route::get('/categories', CategoryController::class)->name('categories');
    Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
    Route::get('/destinations/{destination}', [DestinationController::class, 'show'])->name('destinations.show');
    Route::get('/experiences', [ExperienceController::class, 'index'])->name('experiences.index');
    Route::get('/experiences/{experience}', [ExperienceController::class, 'show'])->name('experiences.show');
});
