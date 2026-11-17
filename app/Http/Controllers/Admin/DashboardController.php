<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MealPlan;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totals = [
            'Users' => User::count(),
            'Recipes' => Recipe::count(),
            'Reviews' => Review::count(),
            'Planned meals' => MealPlan::count(),
        ];

        // Bar chart: how many recipes each category has.
        $categories = Category::withCount('recipes')->orderByDesc('recipes_count')->get();

        // Line chart: new users and new recipes per week, last 8 weeks.
        $weeks = collect(range(7, 0))->map(fn (int $ago) => now()->startOfWeek()->subWeeks($ago));
        $activity = [
            'labels' => $weeks->map(fn (Carbon $w) => $w->format('j M'))->all(),
            'users' => $this->countPerWeek(User::query()->where('created_at', '>=', $weeks->first())->pluck('created_at'), $weeks),
            'recipes' => $this->countPerWeek(Recipe::query()->where('created_at', '>=', $weeks->first())->pluck('created_at'), $weeks),
        ];

        $topRecipes = Recipe::withStats()->has('reviews')->sortBy('top-rated')->take(5)->get();
        $latestReviews = Review::with(['user', 'recipe'])->latest()->take(5)->get();

        // Chart settings read by resources/js/charts.js.
        $charts = [
            'categories' => [
                'type' => 'bar',
                'horizontal' => true,
                'labels' => $categories->pluck('name'),
                'series' => [['label' => 'Recipes', 'data' => $categories->pluck('recipes_count')]],
            ],
            'activity' => [
                'type' => 'line',
                'labels' => $activity['labels'],
                'series' => [
                    ['label' => 'New recipes', 'data' => $activity['recipes']],
                    ['label' => 'New users', 'data' => $activity['users']],
                ],
            ],
        ];

        return view('admin.dashboard', compact('totals', 'categories', 'charts', 'topRecipes', 'latestReviews'));
    }

    /**
     * Counted in PHP rather than with SQL date functions, so it works the
     * same on MySQL (the site) and SQLite (the tests).
     *
     * @param  Collection<int, Carbon>  $dates
     * @param  Collection<int, Carbon>  $weeks
     * @return list<int>
     */
    private function countPerWeek(Collection $dates, Collection $weeks): array
    {
        return $weeks->map(fn (Carbon $start) => $dates
            ->filter(fn ($date) => $date->between($start, $start->copy()->endOfWeek()))
            ->count()
        )->all();
    }
}
