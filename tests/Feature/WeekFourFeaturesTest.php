<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\MealPlan;
use App\Models\Recipe;
use App\Models\User;
use App\Services\RecipeMatcher;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeekFourFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function recipeWith(string $title, array $ingredients): Recipe
    {
        $recipe = Recipe::factory()->create(['title' => $title]);
        foreach ($ingredients as $name) {
            $recipe->ingredients()->attach(Ingredient::firstOrCreate(['name' => $name]), ['quantity' => 1, 'unit' => 'pcs']);
        }

        return $recipe;
    }

    public function test_what_can_i_cook_ranks_recipes_by_how_much_you_have(): void
    {
        $this->recipeWith('Fried Egg', ['Egg', 'Salt']);                       // 100% (salt is a basic)
        $this->recipeWith('Egg Fried Rice', ['Egg', 'Cooked rice', 'Spring onion']); // 2 of 3
        $this->recipeWith('Pancakes', ['Egg', 'Flour', 'Milk', 'Butter']);       // 1 of 4
        $this->recipeWith('Salad', ['Lettuce']);                                // no match

        $results = app(RecipeMatcher::class)->match(['egg', 'cooked rice']);

        $this->assertSame(['Fried Egg', 'Egg Fried Rice', 'Pancakes'], $results->pluck('recipe.title')->all());
        $this->assertSame([100, 67, 25], $results->pluck('percent')->all());
        $this->assertSame(['Spring onion'], $results[1]['missing']);
    }

    public function test_exact_ingredient_names_win_over_partial_matches(): void
    {
        Ingredient::create(['name' => 'Egg']);
        Ingredient::create(['name' => 'Egg noodles']);
        Ingredient::create(['name' => 'Chicken breast']);
        Ingredient::create(['name' => 'Chicken thigh']);

        $found = app(RecipeMatcher::class)->findIngredients(['egg', 'chicken'])->pluck('name')->sort()->values()->all();

        $this->assertSame(['Chicken breast', 'Chicken thigh', 'Egg'], $found);
    }

    public function test_what_can_i_cook_page(): void
    {
        $this->recipeWith('Fried Egg', ['Egg']);

        $this->get(route('what-can-i-cook'))->assertOk()->assertSee("What's in your fridge?", false);

        $this->get(route('what-can-i-cook', ['have' => ['Egg']]))
            ->assertOk()
            ->assertSee('Fried Egg')
            ->assertSee('You have everything!');

        $this->get(route('what-can-i-cook', ['have' => ['Unobtainium']]))
            ->assertOk()
            ->assertSee('No recipes use those ingredients yet.');

        // Odd input doesn't break the page.
        $this->get('/what-can-i-cook?have=notalist')->assertOk();
        $this->get('/what-can-i-cook?have[0][]=nested')->assertOk();
    }

    public function test_shopping_list_downloads_as_pdf(): void
    {
        $user = User::factory()->create();
        $recipe = $this->recipeWith('Fried Egg', ['Egg']);
        MealPlan::factory()->for($user)->for($recipe)->create(['date' => now()->startOfWeek()]);

        $response = $this->actingAs($user)->get(route('shopping-list.pdf'));

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertStringContainsString('shopping-list-'.now()->startOfWeek()->toDateString().'.pdf', $response->headers->get('Content-Disposition'));
    }

    public function test_shopping_list_pdf_is_rate_limited_after_ten_requests_per_minute(): void
    {
        $user = User::factory()->create();
        $recipe = $this->recipeWith('Fried Egg', ['Egg']);
        MealPlan::factory()->for($user)->for($recipe)->create(['date' => now()->startOfWeek()]);

        for ($i = 1; $i <= 10; $i++) {
            $this->actingAs($user)->get(route('shopping-list.pdf'))->assertOk();
        }

        $this->actingAs($user)->get(route('shopping-list.pdf'))->assertStatus(429);
    }

    public function test_friendly_error_pages(): void
    {
        $this->get('/recipes/this-recipe-does-not-exist')
            ->assertNotFound()
            ->assertSee("We couldn't find that page");

        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))
            ->assertForbidden()
            ->assertSee("You can't open this page");
    }

    public function test_seed_demo_command_only_runs_on_an_empty_database(): void
    {
        $this->artisan('mealmate:seed-demo')->assertSuccessful();
        $this->assertSame(14, Recipe::count());
        $this->assertNotNull(User::where('email', 'sari@mealmate.test')->first());

        // Running it again (e.g. on the next deploy) adds nothing.
        $this->artisan('mealmate:seed-demo')->expectsOutputToContain('already has users')->assertSuccessful();
        $this->assertSame(14, Recipe::count());
    }

    public function test_demo_password_comes_from_config(): void
    {
        config(['app.demo_password' => 'secret-demo']);
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login'), ['email' => 'user@mealmate.test', 'password' => 'secret-demo']);
        $this->assertAuthenticated();
    }

    public function test_seed_demo_refuses_a_weak_or_missing_demo_password_in_production(): void
    {
        $this->app['env'] = 'production';
        config(['app.demo_password' => 'password']);

        $this->artisan('mealmate:seed-demo')->assertFailed();
        $this->assertSame(0, User::count());

        config(['app.demo_password' => '']);
        $this->artisan('mealmate:seed-demo')->assertFailed();
        $this->assertSame(0, User::count());
    }

    public function test_seed_demo_runs_in_production_with_a_strong_demo_password(): void
    {
        $this->app['env'] = 'production';
        config(['app.demo_password' => 'a-strong-private-password']);

        $this->artisan('mealmate:seed-demo')->assertSuccessful();
        $this->assertNotNull(User::where('email', 'admin@mealmate.test')->first());
    }
}
