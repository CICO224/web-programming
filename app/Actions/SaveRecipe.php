<?php

namespace App\Actions;

use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Saves a recipe together with its photo, ingredients and steps.
 * Used by both "create" and "update", so the logic lives in one place.
 */
class SaveRecipe
{
    public function handle(Recipe $recipe, array $data, ?UploadedFile $image = null, bool $removeImage = false): Recipe
    {
        $oldImage = $recipe->image;

        $recipe->fill([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'prep_time' => $data['prep_time'],
            'cook_time' => $data['cook_time'],
            'servings' => $data['servings'],
            'difficulty' => $data['difficulty'],
        ]);

        if ($image) {
            $recipe->image = $image->store('recipes', 'public');
        } elseif ($removeImage) {
            $recipe->image = null;
        }

        DB::transaction(function () use ($recipe, $data) {
            $recipe->save();

            // Replace the ingredient list with what was submitted.
            $recipe->ingredients()->detach();
            foreach (array_values($data['ingredients']) as $position => $row) {
                $recipe->ingredients()->attach($this->ingredientId($row['name']), [
                    'quantity' => $row['quantity'] ?? null,
                    'unit' => filled($row['quantity'] ?? null) ? ($row['unit'] ?? null) : null,
                    'note' => $row['note'] ?? null,
                    'position' => $position,
                ]);
            }

            // Replace the steps with what was submitted.
            $recipe->steps()->delete();
            foreach (array_values($data['steps']) as $index => $instruction) {
                $recipe->steps()->create([
                    'position' => $index + 1,
                    'instruction' => $instruction,
                ]);
            }
        });

        // Only remove the old photo once the new data is safely saved.
        if ($oldImage && $oldImage !== $recipe->image) {
            Storage::disk('public')->delete($oldImage);
        }

        return $recipe;
    }

    /**
     * Find an ingredient in the shared list, ignoring upper/lower case,
     * or add it. "garlic" and "Garlic" end up as the same ingredient.
     */
    private function ingredientId(string $name): int
    {
        $name = Str::squish($name);

        $existing = Ingredient::whereRaw('LOWER(name) = ?', [Str::lower($name)])->first();

        return ($existing ?? Ingredient::create(['name' => Str::ucfirst($name)]))->id;
    }
}
