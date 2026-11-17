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
use Illuminate\Support\Str;
use Illuminate\View\View;

class RecipeController extends Controller
{
    /** Sort options on the Browse page: URL value => label. */
    public const SORTS = [
        'newest' => 'Newest',
        'top-rated' => 'Top rated',
        'popular' => 'Most saved',
        'quickest' => 'Quickest',
    ];

    /** Browse page: search, filter, sort and paginate all recipes. */
    public function index(Request $request): View
    {
        // Read the filters from the URL. Unknown values (e.g. ?sort=abc) are ignored.
        $categories = Category::orderBy('name')->get();
        $category = $categories->firstWhere('slug', $request->query('category'));
        $maxTime = (int) $request->query('max_time');

        $filters = [
            'q' => Str::limit(trim((string) $request->query('q')), 100, ''),
            'category' => $category?->slug,
            'difficulty' => Difficulty::tryFrom((string) $request->query('difficulty'))?->value,
            'max_time' => in_array($maxTime, [15, 30, 60], true) ? $maxTime : null,
            'sort' => array_key_exists((string) $request->query('sort'), self::SORTS) ? $request->query('sort') : 'newest',
        ];

        $recipes = Recipe::query()
            ->with('category')
            ->withStats($request->user())
            ->search($filters['q'])
            ->when($category, fn ($q) => $q->whereBelongsTo($category))
            ->when($filters['difficulty'], fn ($q, $difficulty) => $q->where('difficulty', $difficulty))
            ->maxTime($filters['max_time'])
            ->sortBy($filters['sort'])
            ->paginate(12)
            ->withQueryString(); // keep the filters in the page links

        return view('recipes.index', [
            'recipes' => $recipes,
            'categories' => $categories,
            'difficulties' => Difficulty::cases(),
            'sorts' => self::SORTS,
            'filters' => $filters,
            'hasFilters' => collect($filters)->except('sort')->filter()->isNotEmpty(),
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
