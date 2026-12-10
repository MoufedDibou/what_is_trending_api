<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use Modules\Discovery\Http\Controllers\{AttractionController, SearchController};
use Modules\Geography\Http\Controllers\GeographyController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');





Route::prefix('v1')->group(function () {

    // Geography
    Route::get('/countries', [GeographyController::class, 'countries']);
    Route::get('/countries/{slug}/governorates', [GeographyController::class, 'governoratesOf']);
    Route::get('/governorates/{slug}', [GeographyController::class, 'showGovernorate']);
    Route::get('/governorates/{slug}/cities', [GeographyController::class, 'citiesOf']);
    Route::get('/cities/{slug}', [GeographyController::class, 'showCity']);
    Route::get('/cities/{slug}/villages', [GeographyController::class, 'villagesOf']);
    Route::get('/villages/{slug}', [GeographyController::class, 'showVillage']);

    // Discovery (polymorphic — {type} is one of: country|governorate|city|village)
    Route::get('/{type}/{slug}/categories', [AttractionController::class, 'categories'])
        ->whereIn('type', ['country', 'governorate', 'city', 'village']);

    Route::get('/{type}/{slug}/attractions', [AttractionController::class, 'index'])
        ->whereIn('type', ['country', 'governorate', 'city', 'village']);

    Route::get('/attractions/{id}', [AttractionController::class, 'show'])
        ->whereNumber('id');

    // Search
    Route::get('/search', SearchController::class);
});
