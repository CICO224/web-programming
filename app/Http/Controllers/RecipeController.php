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
use Illuminate\Support\Str;
use Illuminate\View\View;

class RecipeController extends Controller
{
    /** Browse page: search, filter by category and paginate all recipes (newest first). */
    public function index(Request $request): View
    {
        // Read the filters from the URL. Unknown categories are ignored.
        $categories = Category::orderBy('name')->get();
        $category = $categories->firstWhere('slug', $request->query('category'));

        $filters = [
            'q' => Str::limit($this->queryText($request, 'q'), 100, ''),
            'category' => $category?->slug,
        ];

        $recipes = Recipe::query()
            ->with('category')
            ->withStats($request->user())
            ->search($filters['q'])
            ->when($category, fn ($q) => $q->whereBelongsTo($category))
            ->sortBy('newest')
            ->paginate(12)
            ->withQueryString(); // keep the filters in the page links

        return view('recipes.index', [
            'recipes' => $recipes,
            'categories' => $categories,
            'filters' => $filters,
            'hasFilters' => collect($filters)->filter()->isNotEmpty(),
        ]);
    }

    /** The logged-in user's own recipes. */
    public function mine(Request $request): View
    {
        $recipes = $request->user()->recipes()
            ->with('category')
            ->withStats($request->user())
            ->latest()
            ->paginate(12);

        return view('recipes.mine', compact('recipes'));
    }

    public function show(Request $request, Recipe $recipe): View
    {
        $viewer = $request->user();

        $recipe->load(['user', 'category', 'ingredients', 'steps', 'reviews.user'])
            ->loadAvg('reviews', 'rating')
            ->loadCount(['reviews', 'favoritedBy']);

        // How many reviews gave 5 stars, 4 stars, ... for the rating breakdown bars.
        $ratingBreakdown = collect([5, 4, 3, 2, 1])
            ->mapWithKeys(fn ($stars) => [$stars => $recipe->reviews->where('rating', $stars)->count()]);

        return view('recipes.show', [
            'recipe' => $recipe,
            'ratingBreakdown' => $ratingBreakdown,
            'myReview' => $viewer ? $recipe->reviews->firstWhere('user_id', $viewer->id) : null,
            'isFavorited' => $viewer?->hasFavorited($recipe) ?? false,
            'moreRecipes' => Recipe::with('category')
                ->withStats($viewer)
                ->whereKeyNot($recipe->id)
                ->when($recipe->category_id, fn ($q) => $q->where('category_id', $recipe->category_id))
                ->inRandomOrder()
                ->take(4)
                ->get(),
        ]);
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
            ->with('success', __('Your recipe has been published!'));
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
            ->with('success', __('Recipe updated.'));
    }

    public function destroy(Recipe $recipe): RedirectResponse
    {
        $recipe->delete(); // also deletes the photo file (see Recipe::booted)

        return redirect()->route('recipes.mine')
            ->with('success', __('":title" was deleted.', ['title' => $recipe->title]));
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
            'initialIngredients' => $ingredients,
            'initialSteps' => $recipe->exists ? $recipe->steps->pluck('instruction')->all() : [],
        ];
    }
}
