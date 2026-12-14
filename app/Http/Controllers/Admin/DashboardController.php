<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MealPlan;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'users' => User::count(),
            'recipes' => Recipe::count(),
            'reviews' => Review::count(),
            'planned_meals_this_week' => MealPlan::inWeek(now()->startOfWeek()->toImmutable())->count(),
        ];

        $latestRecipes = Recipe::with(['user', 'category'])->latest()->orderByDesc('id')->take(5)->get();
        $latestReviews = Review::with(['user', 'recipe'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestRecipes', 'latestReviews'));
    }
}
