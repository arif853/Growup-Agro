<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Property\PropertyController;
use App\Http\Controllers\Admin\Property\PropertyPackageController;

Route::middleware(['auth:admin', 'verified'])->group(function () {


    Route::view('/dashboard/properties/', 'admin.property.dashboard')->name('properties.dashboard');

    Route::prefix('/dashboard/properties/property')->controller(PropertyController::class)->group(function () {
        Route::get('/', 'index')->name('property.index');
        Route::post('/store', 'store')->name('property.store');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('property.toggle-status');
        Route::put('/update/{id}', 'update')->name('property.update');
        Route::delete('/destroy/{id}', 'destroy')->name('property.destroy');
    });

    Route::prefix('/dashboard/properties/property-info')->controller(PropertyPackageController::class)->group(function () {
        Route::get('/', 'index')->name('property-info.index');
        Route::post('/store', 'store')->name('property-info.store');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('property-info.toggle-status');
        Route::put('/update/{id}', 'update')->name('property-info.update');
        Route::delete('/destroy/{id}', 'destroy')->name('property-info.destroy');
        Route::get('/order-property', 'orderProperty')->name('order-property.index');
    });
});
