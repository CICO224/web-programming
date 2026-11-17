<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Public profile page for a user ("cook") and the recipes they've shared. */
class CookController extends Controller
{
    public function show(Request $request, User $user): View
    {
        $recipes = $user->recipes()
            ->with('category')
            ->withStats($request->user())
            ->latest()
            ->paginate(12);

        $stats = [
            'recipes' => $user->recipes()->count(),
            'reviews' => $user->reviews()->count(),
            'avgRating' => $user->recipes()->join('reviews', 'reviews.recipe_id', '=', 'recipes.id')->avg('reviews.rating'),
        ];

        return view('cooks.show', compact('user', 'recipes', 'stats'));
    }
}
