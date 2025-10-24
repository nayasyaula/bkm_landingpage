<?php

use App\Http\Controllers\EventInsightController;
use App\Http\Controllers\FeaturedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WhyUsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/why-us', [WhyUsController::class, 'index'])->name('why-us');
Route::get('/featured', [FeaturedController::class, 'index'])->name('featured');
Route::get('/event-insight', [EventInsightController::class, 'index'])->name('event-insight');