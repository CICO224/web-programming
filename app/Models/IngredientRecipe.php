<?php

namespace App\Models;

use App\Enums\Unit;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * One row of a recipe's ingredient list: "300 g chicken breast, diced".
 * Reached through $recipe->ingredients as $ingredient->pivot.
 */
class IngredientRecipe extends Pivot
{
    protected $table = 'ingredient_recipe';

    public $incrementing = true;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'quantity' => 'float',
            'unit' => Unit::class,
            'position' => 'integer',
        ];
    }
}
