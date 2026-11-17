<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrowseRecipesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_recipes_and_categories(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Plan your week')
            ->assertSee('Top rated')
            ->assertSee('Breakfast');
    }

    public function test_dashboard_redirects_to_home(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertRedirect('/');
    }

    public function test_search_matches_title_and_ingredients(): void
    {
        Recipe::factory()->create(['title' => 'Soto Ayam']);
        $curry = Recipe::factory()->create(['title' => 'Green Curry']);
        $curry->ingredients()->attach(Ingredient::create(['name' => 'Coconut milk']));
        Recipe::factory()->create(['title' => 'Pancakes']);

        $this->get(route('recipes.index', ['q' => 'soto']))
            ->assertSee('Soto Ayam')->assertDontSee('Pancakes');

        $this->get(route('recipes.index', ['q' => 'coconut']))
            ->assertSee('Green Curry')->assertDontSee('Soto Ayam');
    }

    public function test_filters_by_category_difficulty_and_time(): void
    {
        $soup = Category::create(['name' => 'Soup']);
        Recipe::factory()->for($soup)->create(['title' => 'Quick Easy Soup', 'difficulty' => 'easy', 'prep_time' => 5, 'cook_time' => 10]);
        Recipe::factory()->for($soup)->create(['title' => 'Slow Hard Soup', 'difficulty' => 'hard', 'prep_time' => 30, 'cook_time' => 90]);
        Recipe::factory()->create(['title' => 'Not A Soup', 'difficulty' => 'easy', 'prep_time' => 5, 'cook_time' => 5]);

        $this->get(route('recipes.index', ['category' => 'soup']))
            ->assertSee('Quick Easy Soup')->assertSee('Slow Hard Soup')->assertDontSee('Not A Soup');

        $this->get(route('recipes.index', ['difficulty' => 'hard']))
            ->assertSee('Slow Hard Soup')->assertDontSee('Quick Easy Soup');

        $this->get(route('recipes.index', ['max_time' => 15]))
            ->assertSee('Quick Easy Soup')->assertSee('Not A Soup')->assertDontSee('Slow Hard Soup');
    }

    public function test_sort_by_top_rated(): void
    {
        $low = Recipe::factory()->create(['title' => 'Low Rated Dish']);
        $high = Recipe::factory()->create(['title' => 'High Rated Dish']);
        Review::factory()->for($low)->create(['rating' => 2]);
        Review::factory()->for($high)->create(['rating' => 5]);

        $this->get(route('recipes.index', ['sort' => 'top-rated']))
            ->assertSeeInOrder(['High Rated Dish', 'Low Rated Dish']);
    }

    public function test_unknown_filter_values_are_ignored(): void
    {
        Recipe::factory()->create(['title' => 'Still Here']);

        $this->get(route('recipes.index', ['sort' => 'hacker', 'difficulty' => 'impossible', 'max_time' => 7, 'category' => 'nope']))
            ->assertOk()
            ->assertSee('Still Here');
    }

    public function test_results_are_paginated_and_keep_filters(): void
    {
        Recipe::factory()->count(14)->create(['difficulty' => 'easy']);

        $this->get(route('recipes.index', ['difficulty' => 'easy']))
            ->assertOk()
            ->assertSee('Showing 1–12 of 14 recipes')
            ->assertSee('difficulty=easy&amp;page=2', false);
    }

    public function test_cook_profile_lists_their_recipes(): void
    {
        $cook = User::factory()->create(['name' => 'Sari Wulandari', 'bio' => 'Loves sambal.']);
        Recipe::factory()->for($cook)->create(['title' => 'Sambal Matah']);
        Recipe::factory()->create(['title' => 'Other Cook Dish']);

        $this->get(route('cooks.show', $cook))
            ->assertOk()
            ->assertSee('Sari Wulandari')
            ->assertSee('Loves sambal.')
            ->assertSee('Sambal Matah')
            ->assertDontSee('Other Cook Dish');
    }
}
