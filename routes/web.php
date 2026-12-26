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

Route::middleware('auth')->group(function () {
    Route::get('/bookings/create', [App\Http\Controllers\BookingController::class, 'create'])
        ->name('bookings.create');
    Route::get('/my-bookings', [App\Http\Controllers\BookingController::class, 'mine'])
        ->name('bookings.mine');

    Route::post('/bookings', [App\Http\Controllers\BookingController::class, 'store'])
        ->name('bookings.store');
});

Route::get('/bookings/{booking}/confirm', [App\Http\Controllers\BookingController::class, 'confirm'])
    ->middleware('signed')
    ->name('bookings.confirm');

// Backend Routes

Route::group([
    'middleware' => ['auth', 'role:admin,owner']
], function () {
    Route::get('backend/bookings', [App\Http\Controllers\Backend\BookingController::class, 'index'])
        ->name('backend.bookings.index');
    Route::patch('backend/bookings/{booking}/decision', [App\Http\Controllers\Backend\BookingController::class, 'decide'])
        ->name('backend.bookings.decide');
    Route::resource('backend/services', App\Http\Controllers\Backend\ServiceController::class);
    Route::resource('backend/room-types', App\Http\Controllers\Backend\RoomTypeController::class);
    Route::resource('backend/rooms', App\Http\Controllers\Backend\RoomController::class);
});
