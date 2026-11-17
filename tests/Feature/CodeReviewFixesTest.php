<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MealPlan;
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
        $user = User::factory()->create(['avatar' => UploadedFile::fake()->image('me.jpg')->store('avatars', 'public')]);
        $recipe = Recipe::factory()->for($user)->create(['image' => UploadedFile::fake()->image('dish.jpg')->store('recipes', 'public')]);

        $this->actingAs($user)->delete(route('profile.destroy'), ['password' => 'password'])->assertRedirect('/');

        $this->assertModelMissing($recipe);
        Storage::disk('public')->assertMissing($user->avatar);
        Storage::disk('public')->assertMissing($recipe->image);
    }

    public function test_copying_last_week_twice_does_not_double_the_plan(): void
    {
        $user = User::factory()->create();
        MealPlan::factory()->for($user)->count(2)->sequence(['meal_type' => 'lunch'], ['meal_type' => 'dinner'])
            ->create(['date' => now()->startOfWeek()->subWeek()]);
        $week = now()->startOfWeek()->toDateString();

        $this->actingAs($user)->post(route('planner.copy-previous'), ['week' => $week]);
        $this->actingAs($user)->post(route('planner.copy-previous'), ['week' => $week])
            ->assertSessionHas('success', 'Everything from last week is already in this week.');

        $this->assertSame(2, $user->mealPlans()->whereDate('date', $week)->count());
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
