<?php

use App\Http\Controllers\EventInsightController;
use App\Http\Controllers\FeaturedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WhyUsController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/why-us', [WhyUsController::class, 'index'])->name('why-us');
Route::get('/featured', [FeaturedController::class, 'index'])->name('featured');
// Route::get('/event-insight', [EventInsightController::class, 'index'])->name('event-insight');
// Blog Routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.detail');
Route::post('/blog/{slug}/comment', [BlogController::class, 'storeComment'])->name('blog.comment.store');
Route::get('/blog/category/{category}', [BlogController::class, 'byCategory'])->name('blog.category');
// routes/web.php
Route::get('/featured-events', [FeaturedController::class, 'index'])->name('featured.events');
Route::get('/featured-event/{event}', [FeaturedController::class, 'show'])->name('featured.event.detail');
Route::get('/featured-gallery/{event}', [FeaturedController::class, 'gallery'])->name('featured.event.gallery');