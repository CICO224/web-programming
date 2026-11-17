<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Admin list of every recipe. Editing reuses the normal edit page (admins may edit any recipe). */
class RecipeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $categories = Category::orderBy('name')->get();
        $category = $categories->firstWhere('slug', $request->query('category'));

        $recipes = Recipe::query()
            ->with(['user', 'category'])
            ->withStats()
            ->when($search, fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($category, fn ($q) => $q->whereBelongsTo($category))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.recipes.index', compact('recipes', 'search', 'categories', 'category'));
    }

    public function destroy(Recipe $recipe): RedirectResponse
    {
        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }
        $recipe->delete();

        return back()->with('success', "\"{$recipe->title}\" was deleted.");
    }
}
