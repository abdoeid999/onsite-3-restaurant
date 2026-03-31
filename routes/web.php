<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', function () { return view('contact'); })->name('contact');

// Protected consumer routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cart', function () { return view('cart'); })->name('cart.index');
    Route::get('/orders', function () { return view('orders'); })->name('orders.index');
});

// Admin routes (require authentication and admin role)
Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        $categoriesCount = \App\Models\Category::count();
        $mealsCount = \App\Models\Meal::count();
        return view('admin.dashboard', compact('categoriesCount', 'mealsCount'));
    })->name('dashboard');

    // Category routes
    Route::resource('categories', CategoryController::class);

    // Meal routes
    Route::resource('meals', MealController::class);

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
