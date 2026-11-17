<?php

use App\Http\Controllers\CookController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------------
// Public pages: anyone can see these, even without logging in.
// ---------------------------------------------------------------------
Route::get('/', HomeController::class)->name('home');
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/cooks/{user}', [CookController::class, 'show'])->name('cooks.show');

// Breeze sends people to "dashboard" after logging in; for now that is the home page.
Route::redirect('/dashboard', '/')->name('dashboard');

// ---------------------------------------------------------------------
// Pages that need a login.
// ---------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Recipes. ->can('update', 'recipe') runs RecipePolicy, so only the owner or an admin gets in.
    Route::get('/my-recipes', [RecipeController::class, 'mine'])->name('recipes.mine');
    Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit')->can('update', 'recipe');
    Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update')->can('update', 'recipe');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy')->can('delete', 'recipe');

    // Reviews: one per user per recipe; posting again updates it.
    Route::post('/recipes/{recipe}/reviews', [ReviewController::class, 'store'])->name('reviews.store')->can('review', 'recipe');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy')->can('delete', 'review');

    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/recipes/{recipe}/favorite', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/recipes/{recipe}/favorite', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

// Must come after /recipes/create so "create" isn't read as a recipe name.
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');

require __DIR__.'/auth.php';
