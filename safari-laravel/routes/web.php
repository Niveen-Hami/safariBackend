<?php

use Illuminate\Support\Facades\Route;
use App\Models\Governorate;
use App\Models\Destination;
use App\Http\Controllers\GovernorateController;
use App\Http\Controllers\DestinationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-governorates', function () {
    return Governorate::all();
});

Route::get('/test-relations', function () {

    $governorates = Governorate::with('destinations')->get();

    $destinations = Destination::with('governorate')->get();

    return response()->json([
        'governorates' => $governorates,
        'destinations' => $destinations
    ]);
});

Route::get('/governorates', [GovernorateController::class, 'index']);

Route::get('/destinations', [DestinationController::class, 'index']);

Route::get('/destinations/{id}', [DestinationController::class, 'show'])
    ->name('destinations.show');
    