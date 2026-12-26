<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Pages
Route::get(
    '/',
    [
        App\Http\Controllers\PageController::class,
        'home'
    ]
)->name('pages.home');

Route::get('/about', [App\Http\Controllers\PageController::class, 'about'])->name('pages.about');
Route::get('/services', [App\Http\Controllers\PageController::class, 'services'])->name('pages.services');
Route::get('/contact', [App\Http\Controllers\PageController::class, 'contactForm'])->name('pages.contact_form');
Route::post('/contact', [App\Http\Controllers\PageController::class, 'contact'])->name('pages.contact');
Route::get('/thank-you', [App\Http\Controllers\PageController::class, 'thankYou'])->name('pages.thank_you');

// Room page
Route::get('/rooms', [App\Http\Controllers\RoomController::class, 'index'])->name('pages.room_index');

// Category route
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index']);

// Backend Routes

Route::group([
    'middleware' => ['auth', 'role:admin,owner']
], function () {
    Route::resource('backend/services', App\Http\Controllers\Backend\ServiceController::class);
    Route::resource('backend/room-types', App\Http\Controllers\Backend\RoomTypeController::class);
    Route::resource('backend/rooms', App\Http\Controllers\Backend\RoomController::class);
});
