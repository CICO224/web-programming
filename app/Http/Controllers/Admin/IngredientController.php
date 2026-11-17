<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Keeps the shared ingredient list tidy. Users type ingredient names
 * freely, so duplicates like "Tomatoes" and "Tomato" can appear; merging
 * them keeps the shopping list adding things up correctly.
 */
class IngredientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $ingredients = Ingredient::query()
            ->withCount('recipes')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(30)
            ->withQueryString();

        return view('admin.ingredients.index', [
            'ingredients' => $ingredients,
            'search' => $search,
            'allIngredients' => Ingredient::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $data = $request->validateWithBag("ingredient{$ingredient->id}", [
            'name' => ['required', 'string', 'max:80', Rule::unique('ingredients', 'name')->ignore($ingredient)],
        ], [
            'name.unique' => 'That name already exists. Use "Merge into" instead.',
        ]);

        $ingredient->update($data);

        return back()->with('success', 'Ingredient renamed.');
    }

    /** Move every recipe that uses $ingredient over to $target, then delete $ingredient. */
    public function merge(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $data = $request->validateWithBag("ingredient{$ingredient->id}", [
            'target_id' => ['required', 'integer', 'exists:ingredients,id', Rule::notIn([$ingredient->id])],
        ], [
            'target_id.not_in' => "An ingredient can't be merged into itself.",
        ]);

        $target = Ingredient::findOrFail($data['target_id']);

        DB::transaction(function () use ($ingredient, $target) {
            DB::table('ingredient_recipe')
                ->where('ingredient_id', $ingredient->id)
                ->update(['ingredient_id' => $target->id]);

            $ingredient->delete();
        });

        return back()->with('success', "\"{$ingredient->name}\" was merged into \"{$target->name}\".");
    }

    /** Only unused ingredients can be deleted, so no recipe loses part of its list. */
    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        if ($ingredient->recipes()->exists()) {
            return back()->with('error', "\"{$ingredient->name}\" is still used in recipes. Merge it into another ingredient instead.");
        }

        $ingredient->delete();

        return back()->with('success', "\"{$ingredient->name}\" deleted.");
    }
}
