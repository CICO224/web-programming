<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Tests for problems found in the end-of-project code review. */
class CodeReviewFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_your_own_account_removes_your_photos(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $recipe = Recipe::factory()->for($user)->create(['image' => UploadedFile::fake()->image('dish.jpg')->store('recipes', 'public')]);

        $this->actingAs($user)->delete(route('profile.destroy'), ['password' => 'password'])->assertRedirect('/');

        $this->assertModelMissing($recipe);
        Storage::disk('public')->assertMissing($recipe->image);
    }

    public function test_recipe_slug_stays_the_same_when_the_title_changes(): void
    {
        $recipe = Recipe::factory()->create(['title' => 'Nasi Goreng']);
        $recipe->update(['title' => 'Nasi Goreng Special']);

        $this->assertSame('nasi-goreng', $recipe->fresh()->slug); // old links keep working
    }

    public function test_category_slug_follows_its_name_and_stays_unique(): void
    {
        $soup = Category::create(['name' => 'Soup']);
        $other = Category::create(['name' => 'Stew']);
        $other->update(['name' => 'Soup!']);

        $this->assertSame('soup', $soup->slug);
        $this->assertSame('soup-2', $other->fresh()->slug);
    }
}
