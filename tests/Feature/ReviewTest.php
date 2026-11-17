<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_review_a_recipe(): void
    {
        $recipe = Recipe::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('reviews.store', $recipe), ['rating' => 4, 'comment' => 'Very tasty'])
            ->assertRedirect(route('recipes.show', $recipe).'#reviews');

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id, 'recipe_id' => $recipe->id, 'rating' => 4, 'comment' => 'Very tasty',
        ]);

        $this->get(route('recipes.show', $recipe))->assertSee('Very tasty')->assertSee('Update review');
    }

    public function test_reviewing_again_updates_the_same_review(): void
    {
        $recipe = Recipe::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('reviews.store', $recipe), ['rating' => 2]);
        $this->actingAs($user)->post(route('reviews.store', $recipe), ['rating' => 5, 'comment' => 'Better the second time']);

        $this->assertDatabaseCount('reviews', 1);
        $this->assertSame(5, Review::first()->rating);
    }

    public function test_rating_must_be_between_1_and_5(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('reviews.store', $recipe), ['rating' => 6])
            ->assertSessionHasErrors('rating');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_you_cannot_review_your_own_recipe(): void
    {
        $recipe = Recipe::factory()->create();

        $this->actingAs($recipe->user)
            ->post(route('reviews.store', $recipe), ['rating' => 5])
            ->assertForbidden();

        $this->get(route('recipes.show', $recipe))->assertSee("This is your recipe, so you can't review it.", false);
    }

    public function test_guests_cannot_review(): void
    {
        $recipe = Recipe::factory()->create();

        $this->post(route('reviews.store', $recipe), ['rating' => 5])->assertRedirect(route('login'));
    }

    public function test_only_the_author_or_an_admin_can_delete_a_review(): void
    {
        $review = Review::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('reviews.destroy', $review))
            ->assertForbidden();

        $this->actingAs($review->user)->delete(route('reviews.destroy', $review))->assertRedirect();
        $this->assertModelMissing($review);

        $another = Review::factory()->create();
        $this->actingAs(User::factory()->admin()->create())->delete(route('reviews.destroy', $another));
        $this->assertModelMissing($another);
    }
}
