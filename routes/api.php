<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PropertyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('categories', [CategoryController::class, 'showAll']);
Route::post('properties', [PropertyController::class, 'store']);
Route::get('properties', [PropertyController::class, 'index']);
Route::get('categoriesProperties', [CategoryController::class, 'hasCategory']);
Route::delete('properties/{id}', [PropertyController::class, 'destroy']);
Route::get('filter/{id}', [PropertyController::class, 'filter']);
