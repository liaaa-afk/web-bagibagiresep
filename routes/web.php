<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TrendingController;

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Frontend Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/kategori', [PageController::class, 'category'])->name('category');
Route::get('/resep/{recipe:slug}', [PageController::class, 'rd'])->name('recipe.detail');

// Favorite Routes (requires auth)
Route::middleware('auth')->group(function () {
    Route::get('/favorite', [PageController::class, 'favorite'])->name('favorite');
    Route::post('/favorite/toggle/{recipe:slug}', [FavoriteController::class, 'toggle'])->name('favorite.toggle');
});


// Admin Routes
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [PageController::class, 'admin'])->name('dashboard');
    
    Route::resource('recipes', RecipeController::class);
    Route::post('/recipes/{recipe}/toggle-trending', [TrendingController::class, 'toggle'])
        ->name('recipes.toggle-trending')
        ->where('recipe', '[0-9]+');
    Route::resource('ingredients', IngredientController::class);
    Route::resource('users', UserController::class);
});
