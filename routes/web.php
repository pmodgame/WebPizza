<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\FoodController;

Route::get('/', function () {
    return redirect('/foods');
});

// Static pages
Route::get('/gioi-thieu', function () { return view('pages.about'); })->name('pages.about');
Route::get('/khuyen-mai', function () { return view('pages.promotions'); })->name('pages.promotions');
Route::get('/huong-dan', function () { return view('pages.guide'); })->name('pages.guide');

Route::resource('car', CarController::class);
Route::post('/mfs/ajax', [CarController::class, 'storeMf'])->name('mfs.store_ajax');

Route::resource('foods', FoodController::class);