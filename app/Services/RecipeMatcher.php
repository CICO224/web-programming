<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * "What can I cook?": given the ingredients someone has at home, rank
 * recipes by how much of their ingredient list is covered.
 *
 * Kitchen basics (salt, water, oil...) are assumed to be in every
 * kitchen, so they never count as missing.
 */
class RecipeMatcher
{
    public const PANTRY_BASICS = ['Salt', 'Water', 'Cooking oil', 'Sugar', 'Black pepper', 'Ice cubes'];

    /**
     * @param  list<string>  $names  ingredient names typed by the user
     * @return Collection<int, array{recipe: Recipe, matched: list<string>, missing: list<string>, percent: int}>
     */
    public function match(array $names, ?User $viewer = null): Collection
    {
        $have = $this->findIngredients($names);
        if ($have->isEmpty()) {
            return collect();
        }

        $basics = array_map(Str::lower(...), self::PANTRY_BASICS);
        $isBasic = fn (Ingredient $i) => in_array(Str::lower($i->name), $basics, true);

        return Recipe::query()
            ->whereHas('ingredients', fn ($q) => $q->whereKey($have->keys()))
            ->with(['ingredients', 'category'])
            ->withStats($viewer)
            ->get()
            ->map(function (Recipe $recipe) use ($have, $isBasic) {
                $needed = $recipe->ingredients->reject($isBasic)->unique('id');
                $matched = $needed->filter(fn (Ingredient $i) => $have->has($i->id));

                $missing = $needed->reject(fn (Ingredient $i) => $have->has($i->id));

                return [
                    'recipe' => $recipe,
                    'matched' => $matched->pluck('name')->values()->all(),
                    'missing' => $missing->pluck('name')->values()->all(),
                    'missing_count' => $missing->count(),
                    'percent' => $needed->isEmpty() ? 100 : (int) round($matched->count() / $needed->count() * 100),
                ];
            })
            ->filter(fn (array $result) => $result['matched'] !== [])
            ->sortBy([['percent', 'desc'], ['missing_count', 'asc']]) // best match first, then fewest to buy
            ->values();
    }

    /**
     * Look up typed names in the shared ingredient list, ignoring case.
     * An exact name wins ("egg" finds Egg, not Egg noodles); otherwise a
     * partial match is used ("chicken" finds Chicken breast and Chicken thigh).
     *
     * @param  list<string>  $names
     * @return Collection<int, Ingredient> keyed by id
     */
    public function findIngredients(array $names): Collection
    {
        $all = Ingredient::all(['id', 'name']);

        return collect($names)
            ->map(fn ($name) => Str::lower(Str::squish((string) $name)))
            ->filter()
            ->unique()
            ->take(20)
            ->flatMap(function (string $name) use ($all) {
                $exact = $all->filter(fn (Ingredient $i) => Str::lower($i->name) === $name);

                return $exact->isNotEmpty() ? $exact : $all->filter(fn (Ingredient $i) => Str::contains(Str::lower($i->name), $name));
            })
            ->keyBy('id');
    }
}
