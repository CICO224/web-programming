<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IngredientSuggestTest extends TestCase
{
    use RefreshDatabase;

    private function names(array $names): void
    {
        foreach ($names as $name) {
            Ingredient::create(['name' => $name]);
        }
    }

    public function test_prefix_matches_come_before_contains_matches(): void
    {
        $this->names(['Black garlic', 'Garlic powder', 'Garlic', 'Egg', 'Wild garlic']);

        $this->getJson(route('ingredients.suggest', ['q' => 'gar']))
            ->assertOk()
            ->assertExactJson(['data' => ['Garlic', 'Garlic powder', 'Black garlic', 'Wild garlic']]);
    }

    public function test_it_returns_at_most_ten_names(): void
    {
        $this->names(array_map(fn ($i) => "Pepper {$i}", range(1, 15)));

        $this->assertCount(10, $this->getJson(route('ingredients.suggest', ['q' => 'pep']))->json('data'));
    }

    public function test_like_wildcards_in_the_query_are_literal(): void
    {
        $this->names(['Milk 100%', 'Milk', 'Rice_flour', 'Rice flour']);

        $this->getJson(route('ingredients.suggest', ['q' => '%']))->assertExactJson(['data' => ['Milk 100%']]);
        $this->getJson(route('ingredients.suggest', ['q' => '_']))->assertExactJson(['data' => ['Rice_flour']]);
    }

    public function test_query_must_be_between_1_and_50_characters(): void
    {
        $this->getJson(route('ingredients.suggest'))->assertUnprocessable()->assertJsonValidationErrors('q');
        $this->getJson(route('ingredients.suggest', ['q' => '   ']))->assertUnprocessable();
        $this->getJson(route('ingredients.suggest', ['q' => str_repeat('a', 51)]))->assertUnprocessable();
    }

    public function test_pages_use_the_endpoint_instead_of_embedding_every_name(): void
    {
        $this->names(['Zzz secret spice']);
        $suggestUrl = 'data-suggest="'.route('ingredients.suggest').'"';

        $this->get(route('what-can-i-cook'))->assertOk()->assertSee($suggestUrl, false)->assertDontSee('Zzz secret spice');

        $this->actingAs(\App\Models\User::factory()->create())
            ->get(route('recipes.create'))->assertOk()->assertSee($suggestUrl, false)->assertDontSee('Zzz secret spice');
    }

    public function test_it_is_public_and_rate_limited_to_60_per_minute(): void
    {
        $this->names(['Garlic']);

        for ($i = 0; $i < 60; $i++) {
            $this->getJson(route('ingredients.suggest', ['q' => 'g']))->assertOk();
        }

        $this->getJson(route('ingredients.suggest', ['q' => 'g']))->assertStatus(429);
    }
}
