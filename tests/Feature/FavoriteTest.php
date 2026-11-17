<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FavoriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_heart_button_saves_and_unsaves_with_json(): void
    {
        $recipe = Recipe::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('favorites.store', $recipe))
            ->assertOk()
            ->assertJson(['favorited' => true, 'count' => 1]);

        // Saving twice doesn't create a duplicate.
        $this->actingAs($user)->postJson(route('favorites.store', $recipe))->assertJson(['count' => 1]);

        $this->actingAs($user)
            ->deleteJson(route('favorites.destroy', $recipe))
            ->assertJson(['favorited' => false, 'count' => 0]);
    }

    public function test_heart_button_works_without_javascript(): void
    {
        $recipe = Recipe::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('recipes.show', $recipe))
            ->post(route('favorites.store', $recipe))
            ->assertRedirect(route('recipes.show', $recipe));

        $this->assertTrue($user->hasFavorited($recipe));
    }

    public function test_favorites_page_lists_saved_recipes(): void
    {
        $user = User::factory()->create();
        $saved = Recipe::factory()->create(['title' => 'Saved Dish']);
        Recipe::factory()->create(['title' => 'Unsaved Dish']);
        $user->favoriteRecipes()->attach($saved);

        $this->actingAs($user)->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('Saved Dish')
            ->assertDontSee('Unsaved Dish')
            ->assertSee('Remove from favorites');
    }

    public function test_guests_are_sent_to_login(): void
    {
        $recipe = Recipe::factory()->create();

        $this->post(route('favorites.store', $recipe))->assertRedirect(route('login'));
        $this->get(route('favorites.index'))->assertRedirect(route('login'));
    }

    public function test_profile_photo_and_bio_can_be_updated(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'bio' => 'I cook every weekend.',
            'avatar' => UploadedFile::fake()->image('me.jpg', 200, 200),
        ])->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('I cook every weekend.', $user->bio);
        Storage::disk('public')->assertExists($user->avatar);
    }

    public function test_email_with_line_breaks_is_rejected(): void
    {
        $this->post(route('register'), [
            'name' => 'Test',
            'email' => "test@example.com\r\nBcc: victim@example.com",
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
