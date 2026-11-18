<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CookController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngredientSuggestController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShoppingListController;
use App\Http\Controllers\WhatCanICookController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------------
// Public pages: anyone can see these, even without logging in.
// ---------------------------------------------------------------------
Route::get('/', HomeController::class)->name('home');
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/cooks/{user}', [CookController::class, 'show'])->name('cooks.show');
Route::get('/what-can-i-cook', WhatCanICookController::class)->name('what-can-i-cook')->middleware('throttle:what-can-i-cook');
Route::get('/ingredients/suggest', IngredientSuggestController::class)->name('ingredients.suggest')->middleware('throttle:ingredients-suggest');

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
    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store')->middleware('throttle:recipes-store');
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit')->can('update', 'recipe');
    Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update')->can('update', 'recipe');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy')->can('delete', 'recipe');

    // Reviews: one per user per recipe; posting again updates it.
    Route::post('/recipes/{recipe}/reviews', [ReviewController::class, 'store'])->name('reviews.store')->can('review', 'recipe')->middleware('throttle:reviews');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy')->can('delete', 'review');

    // Weekly meal planner (?week=2026-11-16 picks the week; default is this week).
    Route::get('/planner', [MealPlanController::class, 'index'])->name('planner.index');
    Route::post('/planner', [MealPlanController::class, 'store'])->name('planner.store');
    Route::post('/planner/copy-previous-week', [MealPlanController::class, 'copyPreviousWeek'])->name('planner.copy-previous');
    Route::post('/planner/clear-week', [MealPlanController::class, 'clearWeek'])->name('planner.clear');
    Route::patch('/planner/{mealPlan}', [MealPlanController::class, 'update'])->name('planner.update')->can('update', 'mealPlan');
    Route::delete('/planner/{mealPlan}', [MealPlanController::class, 'destroy'])->name('planner.destroy')->can('delete', 'mealPlan');

    // Shopping list built from the week's meal plan.
    Route::get('/shopping-list', [ShoppingListController::class, 'index'])->name('shopping-list.index');
    Route::get('/shopping-list/pdf', [ShoppingListController::class, 'pdf'])->name('shopping-list.pdf')->middleware('throttle:shopping-list-pdf');
    Route::post('/shopping-list/toggle', [ShoppingListController::class, 'toggle'])->name('shopping-list.toggle')->middleware('throttle:shopping-list-toggle');
    Route::post('/shopping-list/reset', [ShoppingListController::class, 'reset'])->name('shopping-list.reset');

    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/recipes/{recipe}/favorite', [FavoriteController::class, 'store'])->name('favorites.store')->middleware('throttle:favorites');
    Route::delete('/recipes/{recipe}/favorite', [FavoriteController::class, 'destroy'])->name('favorites.destroy')->middleware('throttle:favorites');
});

// ---------------------------------------------------------------------
// Admin panel: only for users with role "admin" (see EnsureUserIsAdmin).
// ---------------------------------------------------------------------
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    // Destructive actions need the admin's password re-confirmed within the last 10 minutes (600s),
    // not the 3-hour default in config/auth.php.
    Route::patch('/users/{user}/role', [Admin\UserController::class, 'updateRole'])->name('users.role')->middleware('password.confirm:password.confirm,600');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy')->middleware('password.confirm:password.confirm,600');

    Route::get('/recipes', [Admin\RecipeController::class, 'index'])->name('recipes.index');
    Route::delete('/recipes/{recipe}', [Admin\RecipeController::class, 'destroy'])->name('recipes.destroy');

    Route::get('/categories', [Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/ingredients', [Admin\IngredientController::class, 'index'])->name('ingredients.index');
    Route::put('/ingredients/{ingredient}', [Admin\IngredientController::class, 'update'])->name('ingredients.update');
    Route::post('/ingredients/{ingredient}/merge', [Admin\IngredientController::class, 'merge'])->name('ingredients.merge');
    Route::delete('/ingredients/{ingredient}', [Admin\IngredientController::class, 'destroy'])->name('ingredients.destroy');

    Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// Must come after /recipes/create so "create" isn't read as a recipe name.
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');

require __DIR__.'/auth.php';
