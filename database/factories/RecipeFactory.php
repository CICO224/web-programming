<?php

namespace Database\Factories;

use App\Enums\Difficulty;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Recipe>
 */
class RecipeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => ucfirst(fake()->words(3, true)),
            'description' => fake()->paragraph(),
            'prep_time' => fake()->numberBetween(5, 30),
            'cook_time' => fake()->numberBetween(0, 60),
            'servings' => fake()->numberBetween(1, 6),
            'difficulty' => fake()->randomElement(Difficulty::cases()),
        ];
    }
}
