<?php

namespace Database\Seeders;

use App\Enums\MealType;
use App\Enums\Role;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Fills the site with reviews, favorites and a meal plan,
 * so every page has something to show during the demo.
 */
class DemoActivitySeeder extends Seeder
{
    private const COMMENTS = [
        5 => ['Absolutely delicious, my whole family loved it!', 'Perfect recipe, will make again.', 'Easy to follow and tastes amazing.'],
        4 => ['Really good. I added a bit more chili.', 'Tasty and quick, great for weeknights.', 'Very nice, just needed a little more salt.'],
        3 => ['Pretty good, but took longer than stated.', 'Decent, I would tweak the seasoning next time.'],
        2 => ['It was okay, a bit bland for me.'],
    ];

    public function run(): void
    {
        $users = User::all();
        $recipes = Recipe::all();
        $demo = User::where('email', 'user@mealmate.test')->firstOrFail();

        // Reviews: each recipe gets a few reviews from users who did not post it.
        foreach ($recipes as $recipe) {
            $reviewers = $users
                ->where('id', '!=', $recipe->user_id)
                ->where('role', '!=', Role::Admin)
                ->shuffle()
                ->take(fake()->numberBetween(1, 4));

            foreach ($reviewers as $reviewer) {
                $rating = fake()->randomElement([5, 5, 5, 4, 4, 4, 3, 2]);

                $recipe->reviews()->make([
                    'rating' => $rating,
                    'comment' => fake()->randomElement(self::COMMENTS[$rating]),
                ])->user()->associate($reviewer)->save();
            }
        }

        // Favorites: everyone saves a handful of recipes.
        foreach ($users as $user) {
            $user->favoriteRecipes()->syncWithoutDetaching(
                $recipes->random(min(4, $recipes->count()))->pluck('id')
            );
        }

        // Meal plan for the demo user: this week, Monday to Friday.
        $byTitle = $recipes->keyBy('title');
        $plan = [
            // [day offset from Monday, meal, recipe title]
            [0, MealType::Breakfast, 'Overnight Oats'],
            [0, MealType::Lunch, 'Gado-Gado'],
            [0, MealType::Dinner, 'Nasi Goreng Kampung'],
            [1, MealType::Breakfast, 'Fluffy Banana Pancakes'],
            [1, MealType::Dinner, 'Spaghetti Bolognese'],
            [2, MealType::Lunch, 'Mie Goreng'],
            [2, MealType::Dinner, 'Soto Ayam'],
            [2, MealType::Snack, 'Pisang Goreng'],
            [3, MealType::Breakfast, 'Scrambled Eggs on Toast'],
            [3, MealType::Dinner, 'Chicken Teriyaki Rice Bowl'],
            [4, MealType::Lunch, 'Greek Salad'],
            [4, MealType::Dinner, 'Creamy Tomato Soup'],
        ];
        $monday = now()->startOfWeek();

        foreach ($plan as [$day, $meal, $title]) {
            if (! $recipe = $byTitle->get($title)) {
                continue;
            }

            $demo->mealPlans()->create([
                'recipe_id' => $recipe->id,
                'date' => $monday->copy()->addDays($day),
                'meal_type' => $meal,
                'servings' => 2,
            ]);
        }
    }
}
