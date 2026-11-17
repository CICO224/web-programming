<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    /** The logged-in user's saved recipes, most recently saved first. */
    public function index(Request $request): View
    {
        $recipes = $request->user()->favoriteRecipes()
            ->with('category')
            ->withStats($request->user())
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('favorites.index', compact('recipes'));
    }

    public function store(Request $request, Recipe $recipe): JsonResponse|RedirectResponse
    {
        $request->user()->favoriteRecipes()->syncWithoutDetaching([$recipe->id]);

        return $this->respond($request, $recipe, true);
    }

    public function destroy(Request $request, Recipe $recipe): JsonResponse|RedirectResponse
    {
        $request->user()->favoriteRecipes()->detach($recipe->id);

        return $this->respond($request, $recipe, false);
    }

    /**
     * The heart button sends a background request and wants JSON back.
     * Without JavaScript it is a normal form, so go back to the page.
     */
    private function respond(Request $request, Recipe $recipe, bool $favorited): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'favorited' => $favorited,
                'count' => $recipe->favoritedBy()->count(),
            ]);
        }

        return back();
    }
}
