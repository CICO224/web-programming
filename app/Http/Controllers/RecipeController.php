<?php

namespace App\Http\Controllers;

use App\Actions\SaveRecipe;
use App\Enums\Difficulty;
use App\Enums\Unit;
use App\Http\Requests\RecipeRequest;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RecipeController extends Controller
{
    /** The logged-in user's own recipes. */
    public function mine(Request $request): View
    {
        $recipes = $request->user()->recipes()
            ->with('category')
            ->withStats()
            ->latest()
            ->paginate(12);

        return view('recipes.mine', compact('recipes'));
    }

    public function show(Recipe $recipe): View
    {
        $recipe->load(['user', 'category', 'ingredients', 'steps'])
            ->loadAvg('reviews', 'rating')
            ->loadCount(['reviews', 'favoritedBy']);

        return view('recipes.show', compact('recipe'));
    }

    public function create(): View
    {
        return view('recipes.create', $this->formData(new Recipe([
            'servings' => 2,
            'difficulty' => Difficulty::Easy,
        ])));
    }

    public function store(RecipeRequest $request, SaveRecipe $saveRecipe): RedirectResponse
    {
        $recipe = new Recipe;
        $recipe->user()->associate($request->user());

        $saveRecipe->handle($recipe, $request->validated(), $request->file('image'));

        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Your recipe has been published!');
    }

    public function edit(Recipe $recipe): View
    {
        $recipe->load(['ingredients', 'steps']);

        return view('recipes.edit', $this->formData($recipe));
    }

    public function update(RecipeRequest $request, Recipe $recipe, SaveRecipe $saveRecipe): RedirectResponse
    {
        $saveRecipe->handle(
            $recipe,
            $request->validated(),
            $request->file('image'),
            $request->boolean('remove_image'),
        );

        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Recipe updated.');
    }

    public function destroy(Recipe $recipe): RedirectResponse
    {
        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }

        $recipe->delete();

        return redirect()->route('recipes.mine')
            ->with('success', "\"{$recipe->title}\" was deleted.");
    }

    /** Everything the create/edit form needs. */
    private function formData(Recipe $recipe): array
    {
        $ingredients = $recipe->exists
            ? $recipe->ingredients->map(fn (Ingredient $i) => [
                'name' => $i->name,
                'quantity' => $i->pivot->quantity,
                'unit' => $i->pivot->unit?->value,
                'note' => $i->pivot->note,
            ])->all()
            : [];

        return [
            'recipe' => $recipe,
            'categories' => Category::orderBy('name')->get(),
            'difficulties' => Difficulty::cases(),
            'units' => Unit::cases(),
            'ingredientNames' => Ingredient::orderBy('name')->pluck('name'),
            'initialIngredients' => $ingredients,
            'initialSteps' => $recipe->exists ? $recipe->steps->pluck('instruction')->all() : [],
        ];
    }
}
