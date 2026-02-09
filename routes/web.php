<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\PricePredictionController;

// Redirect to listings as homepage
Route::get('/', [PropertyController::class, 'home'])->name('home');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');

// Laravel Breeze Auth routes
require __DIR__.'/auth.php';

// Public Routes

Route::get('/buy', [PropertyController::class, 'buy'])->name('properties.buy');
Route::get('/rent', [PropertyController::class, 'rent'])->name('properties.rent');

Route::get('/compare', [PropertyController::class, 'compare'])->name('properties.compare');

// ✅ Upload page - placed BEFORE {id} route
Route::get('/properties/upload', [PropertyController::class, 'upload'])->name('property.upload');

// ✅ My Listings shortcut - protected by auth
Route::get('/my-listings', [PropertyController::class, 'myListings'])->middleware('auth')->name('property.my');

// ✅ Authenticated-only routes
Route::middleware(['auth'])->group(function () {
    Route::post('/properties', [PropertyController::class, 'store'])->name('property.store');
    Route::get('/properties/my', [PropertyController::class, 'myListings'])->name('property.my');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('property.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('property.update');
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('property.destroy');

});

// Wishlist toggle via AJAX
Route::post('/wishlist/toggle/{property}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

// ✅ Property detail route placed LAST to avoid conflicts
Route::get('/properties/{id}', [PropertyController::class, 'detail'])->name('properties.detail');

// Optional legacy fallback
Route::get('/property/{id}', [PropertyController::class, 'show'])->name('property.show');

// Dashboard redirect
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// Chatbot
Route::view('/chatbot', 'chatbot')->name('chatbot.page');
Route::post('/chatbot', [ChatbotController::class, 'respond'])->name('chatbot.respond');


Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::get('/properties/compare/pdf', [CompareController::class, 'exportPdf'])->name('compare.export');
Route::get('/compare/shared/{ids}', [CompareController::class, 'shared'])->name('compare.shared');


// In web.php
Route::post('/chatbot/render-cards', function (Request $request) {
    $cards = $request->input('cards', []);
    return view('partials.chat-nearby-cards', compact('cards'))->render();
});



