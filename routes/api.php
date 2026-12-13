<?php

use App\Http\Controllers\DemoRequestController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\MarkaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// routes/api.php
Route::post('/demo-request', [DemoRequestController::class, 'store'])
    ->name('demo.request')
    ->middleware('throttle:5,1');


    Route::group(['middleware' => ['auth:sanctum']], function () {

        Route::get('cities', [CityController::class, 'index'])->name('api.cities.index');
        Route::post('cities', [CityController::class, 'store'])->name('api.cities.store');

        Route::get('markas', [MarkaController::class, 'index'])->name('api.markas.index');
        Route::post('markas', [MarkaController::class, 'store'])->name('api.markas.store');

    });