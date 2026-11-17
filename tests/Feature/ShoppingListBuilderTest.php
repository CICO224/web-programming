<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\MealPlan;
use App\Models\Recipe;
use App\Models\User;
use App\Services\ShoppingListBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShoppingListBuilderTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @param array<string, array{0: ?float, 1: ?string}> $ingredients name => [quantity, unit] */
    private function recipe(int $servings, array $ingredients): Recipe
    {
        $recipe = Recipe::factory()->create(['servings' => $servings]);
        foreach ($ingredients as $name => [$quantity, $unit]) {
            $recipe->ingredients()->attach(Ingredient::firstOrCreate(['name' => $name]), ['quantity' => $quantity, 'unit' => $unit]);
        }

        return $recipe;
    }

    private function plan(Recipe $recipe, int $servings): MealPlan
    {
        return MealPlan::factory()->for($this->user)->for($recipe)->create(['servings' => $servings]);
    }

    private function build(): array
    {
        $plans = $this->user->mealPlans()->with('recipe.ingredients')->get();

        return (new ShoppingListBuilder)->build($plans)->keyBy('name')->all();
    }

    public function test_same_ingredient_from_different_recipes_is_added_up(): void
    {
        $this->plan($this->recipe(2, ['Chicken' => [200, 'g']]), 2);
        $this->plan($this->recipe(2, ['Chicken' => [300, 'g']]), 2);

        $this->assertSame('500 g', $this->build()['Chicken']['amount']);
    }

    public function test_amounts_are_scaled_to_planned_servings(): void
    {
        // A 4-serving recipe planned for 2 people needs half.
        $this->plan($this->recipe(4, ['Rice' => [400, 'g'], 'Egg' => [3, 'pcs']]), 2);

        $list = $this->build();
        $this->assertSame('200 g', $list['Rice']['amount']);
        $this->assertSame('1½ pcs', $list['Egg']['amount']); // 1.5 eggs, rounded up to the nearest half
    }

    public function test_kilograms_and_grams_are_combined(): void
    {
        $this->plan($this->recipe(1, ['Flour' => [0.5, 'kg']]), 1);
        $this->plan($this->recipe(1, ['Flour' => [700, 'g']]), 1);

        $this->assertSame('1.2 kg', $this->build()['Flour']['amount']);
    }

    public function test_units_that_cannot_be_converted_stay_separate(): void
    {
        $this->plan($this->recipe(1, ['Butter' => [2, 'tbsp']]), 1);
        $this->plan($this->recipe(1, ['Butter' => [100, 'g']]), 1);

        $plans = $this->user->mealPlans()->with('recipe.ingredients')->get();
        $amounts = (new ShoppingListBuilder)->build($plans)->where('name', 'Butter')->pluck('amount')->sort()->values()->all();

        $this->assertSame(['100 g', '2 tbsp'], $amounts);
    }

    public function test_to_taste_ingredients_are_listed_once_without_an_amount(): void
    {
        $this->plan($this->recipe(1, ['Salt' => [null, null], 'Pepper' => [null, null]]), 1);
        $this->plan($this->recipe(1, ['Salt' => [1, 'tsp']]), 1);

        $list = $this->build();
        $this->assertSame('1 tsp', $list['Salt']['amount']);   // a real amount wins over "to taste"
        $this->assertSame('to taste', $list['Pepper']['amount']);
    }

    public function test_each_item_lists_the_recipes_it_is_for(): void
    {
        $soup = $this->recipe(1, ['Garlic' => [2, 'clove']]);
        $soup->update(['title' => 'Garlic Soup']);
        $rice = $this->recipe(1, ['Garlic' => [3, 'clove']]);
        $rice->update(['title' => 'Fried Rice']);
        $this->plan($soup, 1);
        $this->plan($rice, 1);
        $this->plan($rice, 1); // the same recipe twice is only named once

        $garlic = $this->build()['Garlic'];
        $this->assertSame('8 cloves', $garlic['amount']);
        $this->assertEqualsCanonicalizing(['Garlic Soup', 'Fried Rice'], $garlic['recipes']);
    }
}
