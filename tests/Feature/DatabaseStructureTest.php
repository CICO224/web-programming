<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Enums\Unit;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_runs(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(14, Recipe::count());
        $this->assertTrue(User::where('email', 'admin@mealmate.test')->first()->isAdmin());

        $demo = User::where('email', 'user@mealmate.test')->first();
        $this->assertFalse($demo->isAdmin());
        $this->assertGreaterThan(0, $demo->mealPlans()->count());
    }

    public function test_recipe_slugs_are_unique(): void
    {
        $first = Recipe::factory()->create(['title' => 'Nasi Goreng']);
        $second = Recipe::factory()->create(['title' => 'Nasi Goreng']);

        $this->assertSame('nasi-goreng', $first->slug);
        $this->assertSame('nasi-goreng-2', $second->slug);
    }

    public function test_recipe_ingredients_keep_amount_and_unit(): void
    {
        $recipe = Recipe::factory()->create();
        $garlic = Ingredient::create(['name' => 'Garlic']);
        $recipe->ingredients()->attach($garlic, ['quantity' => 3, 'unit' => 'clove', 'position' => 0]);

        $pivot = $recipe->fresh()->ingredients->first()->pivot;

        $this->assertSame(3.0, $pivot->quantity);
        $this->assertSame(Unit::Clove, $pivot->unit);
    }

    public function test_deleting_a_recipe_removes_its_steps_ingredients_and_reviews(): void
    {
        $recipe = Recipe::factory()->create();
        $recipe->steps()->create(['position' => 1, 'instruction' => 'Cook it.']);
        $recipe->ingredients()->attach(Ingredient::create(['name' => 'Salt']));
        Review::factory()->for($recipe)->create();

        $recipe->delete();

        $this->assertDatabaseCount('recipe_steps', 0);
        $this->assertDatabaseCount('ingredient_recipe', 0);
        $this->assertDatabaseCount('reviews', 0);
        $this->assertDatabaseHas('ingredients', ['name' => 'Salt']); // master list stays
    }

    public function test_a_user_can_review_a_recipe_only_once(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create();
        Review::factory()->for($user)->for($recipe)->create();

        $this->expectException(QueryException::class);
        Review::factory()->for($user)->for($recipe)->create();
    }

    public function test_role_cannot_be_set_through_mass_assignment(): void
    {
        $user = User::create([
            'name' => 'Sneaky',
            'email' => 'sneaky@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->assertSame(Role::User, $user->fresh()->role);
    }
}
