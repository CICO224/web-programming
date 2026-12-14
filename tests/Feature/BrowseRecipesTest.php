<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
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

    public function test_filters_by_category(): void
    {
        $soup = Category::create(['name' => 'Soup']);
        Recipe::factory()->for($soup)->create(['title' => 'Quick Easy Soup']);
        Recipe::factory()->for($soup)->create(['title' => 'Slow Hard Soup']);
        Recipe::factory()->create(['title' => 'Not A Soup']);

        $this->get(route('recipes.index', ['category' => 'soup']))
            ->assertSee('Quick Easy Soup')->assertSee('Slow Hard Soup')->assertDontSee('Not A Soup');
    }

    public function test_unknown_filter_values_are_ignored(): void
    {
        Recipe::factory()->create(['title' => 'Still Here']);

        $this->get(route('recipes.index', ['category' => 'nope']))
            ->assertOk()
            ->assertSee('Still Here');
    }

    public function test_results_are_paginated_and_keep_filters(): void
    {
        $soup = Category::create(['name' => 'Soup']);
        Recipe::factory()->for($soup)->count(14)->create();

        $this->get(route('recipes.index', ['category' => 'soup']))
            ->assertOk()
            ->assertSee('Showing 1–12 of 14 recipes')
            ->assertSee('category=soup&amp;page=2', false);
    }
}
