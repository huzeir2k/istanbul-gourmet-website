<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public site. Both pages are drawn by the Vue app in resources/js/site.js
Route::view('/', 'welcome')->name('home');
Route::view('/shop', 'welcome')->name('shop');

// Pages that the home and shelves pages replaced
Route::redirect('/about', '/#story')->name('about');
Route::redirect('/contact', '/#visit')->name('contact');
Route::redirect('/products/{id}', '/shop')->name('products.show');

// Dashboard (authenticated users only)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile management
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
