<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $viewer = $request->user();

        $topRated = Recipe::with('category')
            ->withStats($viewer)
            ->has('reviews')
            ->sortBy('top-rated')
            ->take(4)
            ->get();

        $latest = Recipe::with('category')
            ->withStats($viewer)
            ->sortBy('newest')
            ->take(8)
            ->get();

        $categories = Category::withCount('recipes')->orderBy('name')->get();

        return view('home', compact('topRated', 'latest', 'categories'));
    }
}
