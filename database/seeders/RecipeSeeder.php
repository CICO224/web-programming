<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Creates the demo recipes from database/seeders/data/recipes.php,
 * shared out between the non-admin users.
 */
class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $recipes = require database_path('seeders/data/recipes.php');
        $authors = User::where('role', Role::User)->orderBy('id')->get();
        $categories = Category::pluck('id', 'name');

        DB::transaction(function () use ($recipes, $authors, $categories) {
            foreach ($recipes as $i => $data) {
                $recipe = new Recipe([
                    'category_id' => $categories[$data['category']] ?? null,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'image' => self::copyImage($data['image'] ?? null),
                    'prep_time' => $data['prep_time'],
                    'cook_time' => $data['cook_time'],
                    'servings' => $data['servings'],
                    'difficulty' => $data['difficulty'],
                ]);
                $recipe->user()->associate($authors[$i % $authors->count()]);
                $recipe->save();

                foreach ($data['ingredients'] as $position => [$name, $quantity, $unit, $note]) {
                    $ingredient = Ingredient::firstOrCreate(['name' => $name]);

                    $recipe->ingredients()->attach($ingredient->id, [
                        'quantity' => $quantity,
                        'unit' => $unit,
                        'note' => $note,
                        'position' => $position,
                    ]);
                }

                foreach ($data['steps'] as $position => $instruction) {
                    $recipe->steps()->create([
                        'position' => $position + 1,
                        'instruction' => $instruction,
                    ]);
                }
            }
        });
    }

    /** Copy a photo from database/seeders/images into public storage. */
    public static function copyImage(?string $file): ?string
    {
        $source = database_path("seeders/images/{$file}");

        if (! $file || ! File::exists($source)) {
            return null;
        }

        $path = "recipes/{$file}";
        Storage::disk('public')->put($path, File::get($source));

        return $path;
    }
}
