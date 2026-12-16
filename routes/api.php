<?php

use Illuminate\Support\Facades\Route;
use Modules\Discovery\Http\Controllers\{AttractionController, SearchController};
use Modules\Geography\Http\Controllers\GeographyController;

use Modules\Auth\Http\Controllers\AdminAuthController;
use Modules\Auth\Http\Controllers\Admin\AdminUserController;
use Modules\Discovery\Http\Controllers\Admin\{
    AdminAttractionController, AdminAttractionImageController, AdminCategoryController
};
use Modules\Geography\Http\Controllers\Admin\{
    AdminCountryController, AdminGovernorateController, AdminCityController, AdminVillageController
};

// for web platform (for admin and editor )
Route::prefix('v1/admin/auth')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1');
});



Route::prefix('v1/admin')->middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AdminAuthController::class, 'me']);
    Route::post('/auth/logout', [AdminAuthController::class, 'logout']);

    $crud = function (string $uri, string $controller, string $perm, string $param) {
        Route::get($uri, [$controller, 'index'])->middleware("permission:{$perm}.view");
        Route::post($uri, [$controller, 'store'])->middleware("permission:{$perm}.create");
        Route::get("{$uri}/{{$param}}", [$controller, 'show'])->middleware("permission:{$perm}.view");
        Route::match(['put', 'patch'], "{$uri}/{{$param}}", [$controller, 'update'])->middleware("permission:{$perm}.update");
        Route::delete("{$uri}/{{$param}}", [$controller, 'destroy'])->middleware("permission:{$perm}.delete");
    };

    $crud('countries',    AdminCountryController::class,     'geography',  'country');
    $crud('governorates', AdminGovernorateController::class, 'geography',  'governorate');
    $crud('cities',       AdminCityController::class,        'geography',  'city');
    $crud('villages',     AdminVillageController::class,     'geography',  'village');
    $crud('categories',   AdminCategoryController::class,    'categories', 'category');
    $crud('attractions',  AdminAttractionController::class,  'attractions','attraction');




    Route::prefix('attractions/{attraction}/images')->middleware('permission:attractions.update')->group(function () {
        Route::post('/', [AdminAttractionImageController::class, 'store']);
        Route::delete('/{image}', [AdminAttractionImageController::class, 'destroy']);
        Route::patch('/{image}/primary', [AdminAttractionImageController::class, 'setPrimary']);
    });

    Route::prefix('users')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->middleware('permission:users.view');
        Route::post('/', [AdminUserController::class, 'store'])->middleware('permission:users.create');
        Route::get('/{user}', [AdminUserController::class, 'show'])->middleware('permission:users.view');
        Route::match(['put', 'patch'], '/{user}', [AdminUserController::class, 'update'])->middleware('permission:users.update');
        Route::patch('/{user}/role', [AdminUserController::class, 'updateRole'])->middleware('permission:users.update');
        Route::delete('/{user}', [AdminUserController::class, 'destroy'])->middleware('permission:users.delete');
    });
});



// for mobile platform 
Route::prefix('v1')->group(function () {

    Route::get('/countries', [GeographyController::class, 'countries']);
    Route::get('/countries/{slug}/governorates', [GeographyController::class, 'governoratesOf']);
    Route::get('/governorates/{slug}', [GeographyController::class, 'showGovernorate']);
    Route::get('/governorates/{slug}/cities', [GeographyController::class, 'citiesOf']);
    Route::get('/cities/{slug}', [GeographyController::class, 'showCity']);
    Route::get('/cities/{slug}/villages', [GeographyController::class, 'villagesOf']);
    Route::get('/villages/{slug}', [GeographyController::class, 'showVillage']);

    Route::get('/{type}/{slug}/categories', [AttractionController::class, 'categories'])
        ->whereIn('type', ['country', 'governorate', 'city', 'village']);

    Route::get('/{type}/{slug}/attractions', [AttractionController::class, 'index'])
        ->whereIn('type', ['country', 'governorate', 'city', 'village']);

    Route::get('/attractions/{id}', [AttractionController::class, 'show'])
        ->whereNumber('id');

    Route::get('/search', SearchController::class);
});