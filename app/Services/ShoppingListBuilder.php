<?php

namespace App\Services;

use App\Enums\Unit;
use App\Models\MealPlan;
use App\Support\Quantity;
use Illuminate\Support\Collection;

/**
 * Turns a week of meal plans into one shopping list.
 *
 * For every planned meal, each ingredient amount is scaled to the planned
 * servings (a 4-serving recipe planned for 2 needs half of everything),
 * converted to a base unit (kg -> g, l -> ml) and added to the same
 * ingredient from other meals. So 200 g + 0.3 kg chicken = 500 g chicken.
 *
 * Amounts in units that can't be converted (e.g. 2 tbsp and 100 g of
 * butter) stay as separate lines.
 */
class ShoppingListBuilder
{
    /** Units where buying a fraction makes little sense, so round up to half. */
    private const ROUND_UP_TO_HALF = [Unit::Piece, Unit::Clove, Unit::Slice, Unit::Can];

    /**
     * @param  Collection<int, MealPlan>  $mealPlans  loaded with recipe.ingredients
     * @return Collection<int, array{key: string, name: string, quantity: ?float, unit: ?Unit, amount: string, recipes: list<string>}>
     */
    public function build(Collection $mealPlans): Collection
    {
        $items = [];
        $toTaste = []; // ingredients used without an amount, e.g. salt

        foreach ($mealPlans as $plan) {
            $recipe = $plan->recipe;
            $factor = $plan->servings / max(1, $recipe->servings);

            foreach ($recipe->ingredients as $ingredient) {
                $pivot = $ingredient->pivot;

                if ($pivot->quantity === null) {
                    $toTaste[$ingredient->id]['name'] = $ingredient->name;
                    $toTaste[$ingredient->id]['recipes'][$recipe->id] = $recipe->title;

                    continue;
                }

                [$unit, $multiplier] = $pivot->unit ? $pivot->unit->toBase() : [null, 1];
                $key = $ingredient->id.':'.($unit?->value ?? 'each');

                $items[$key] ??= [
                    'key' => $key,
                    'ingredient_id' => $ingredient->id,
                    'name' => $ingredient->name,
                    'quantity' => 0.0,
                    'unit' => $unit,
                    'recipes' => [],
                ];
                $items[$key]['quantity'] += $pivot->quantity * $multiplier * $factor;
                $items[$key]['recipes'][$recipe->id] = $recipe->title;
            }
        }

        // "To taste" ingredients only get their own line if no meal needs a real amount.
        $withAmounts = array_column($items, 'ingredient_id');
        foreach ($toTaste as $id => $entry) {
            if (! in_array($id, $withAmounts, true)) {
                $items["{$id}:taste"] = [
                    'key' => "{$id}:taste",
                    'ingredient_id' => $id,
                    'name' => $entry['name'],
                    'quantity' => null,
                    'unit' => null,
                    'recipes' => $entry['recipes'],
                ];
            }
        }

        return collect($items)
            ->map(fn (array $item) => $this->finish($item))
            ->sortBy(fn (array $item) => mb_strtolower($item['name']))
            ->values();
    }

    /** Round, switch big amounts back to kg / l, and add the display text. */
    private function finish(array $item): array
    {
        $quantity = $item['quantity'];
        $unit = $item['unit'];

        if ($quantity !== null) {
            if ($unit === Unit::Gram && $quantity >= 1000) {
                [$quantity, $unit] = [$quantity / 1000, Unit::Kilogram];
            } elseif ($unit === Unit::Milliliter && $quantity >= 1000) {
                [$quantity, $unit] = [$quantity / 1000, Unit::Liter];
            }

            $quantity = match (true) {
                in_array($unit, [Unit::Gram, Unit::Milliliter], true) => ceil($quantity),
                in_array($unit, self::ROUND_UP_TO_HALF, true) || $unit === null => ceil($quantity * 2) / 2,
                default => round($quantity, 2),
            };
        }

        unset($item['ingredient_id']);

        return array_merge($item, [
            'quantity' => $quantity,
            'unit' => $unit,
            'amount' => $quantity === null ? __('to taste') : Quantity::format($quantity, $unit),
            'recipes' => array_values($item['recipes']),
        ]);
    }
}
