<?php

namespace Database\Factories;

use App\Enums\MealType;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MealPlan>
 */
class MealPlanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'recipe_id' => Recipe::factory(),
            'date' => now()->startOfWeek()->addDays(fake()->numberBetween(0, 6)),
            'meal_type' => fake()->randomElement(MealType::cases()),
            'servings' => fake()->numberBetween(1, 4),
        ];
    }
}
