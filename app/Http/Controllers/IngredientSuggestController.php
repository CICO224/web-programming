<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * GET /ingredients/suggest?q=gar  ->  { "data": ["Garlic", "Garlic powder"] }
 *
 * Autocomplete for ingredient names (API-Contract.md, BE-01): names that start
 * with q come first, then names that merely contain it; at most 10, A-Z within
 * each group. Public and rate-limited (throttle:ingredients-suggest).
 */
class IngredientSuggestController extends Controller
{
    public const LIMIT = 10;

    public function __invoke(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));
        $request->merge(['q' => $term]);
        $request->validate(['q' => ['required', 'string', 'min:1', 'max:50']]);

        // '!' as the LIKE escape character behaves the same on MySQL and SQLite
        // (backslash is only the default on MySQL).
        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term);

        $names = Ingredient::query()
            ->whereRaw("name LIKE ? ESCAPE '!'", ['%'.$escaped.'%'])
            ->orderByRaw("CASE WHEN name LIKE ? ESCAPE '!' THEN 0 ELSE 1 END", [$escaped.'%'])
            ->orderBy('name')
            ->limit(self::LIMIT)
            ->pluck('name');

        return response()->json(['data' => $names]);
    }
}
