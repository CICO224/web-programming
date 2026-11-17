<?php

namespace Tests\Feature;

use App\Models\Ingredient;
use App\Models\MealPlan;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MealPlannerTest extends TestCase
{
    use RefreshDatabase;

    private function monday(): string
    {
        return now()->startOfWeek()->toDateString();
    }

    public function test_planner_shows_this_weeks_meals_including_sunday(): void
    {
        $user = User::factory()->create();
        MealPlan::factory()->for($user)->for(Recipe::factory()->create(['title' => 'Monday Soup']))
            ->create(['date' => now()->startOfWeek(), 'meal_type' => 'lunch']);
        MealPlan::factory()->for($user)->for(Recipe::factory()->create(['title' => 'Sunday Roast']))
            ->create(['date' => now()->startOfWeek()->addDays(6), 'meal_type' => 'dinner']);
        MealPlan::factory()->for($user)->for(Recipe::factory()->create(['title' => 'Next Week Pie']))
            ->create(['date' => now()->startOfWeek()->addWeek()]);

        $this->actingAs($user)->get(route('planner.index'))
            ->assertOk()
            ->assertSee('Monday Soup')
            ->assertSee('Sunday Roast')
            ->assertViewHas('mealCount', 2) // "Next Week Pie" is still in the recipe picker, so count instead
            ->assertSeeText('meals planned this week');
    }

    public function test_planner_only_shows_your_own_meals(): void
    {
        MealPlan::factory()->for(Recipe::factory()->create(['title' => 'Someone Elses Meal']))->create(['date' => now()]);

        $this->actingAs(User::factory()->create())->get(route('planner.index'))
            ->assertViewHas('mealCount', 0)
            ->assertSeeText('Nothing planned yet');
    }

    public function test_a_recipe_can_be_added_to_the_plan(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->create(['title' => 'Nasi Goreng']);
        $tuesday = now()->startOfWeek()->addDay()->toDateString();

        $this->actingAs($user)->post(route('planner.store'), [
            'recipe_id' => $recipe->id,
            'date' => $tuesday,
            'meal_type' => 'dinner',
            'servings' => 3,
        ])->assertRedirect(route('planner.index', ['week' => $this->monday()]))
            ->assertSessionHas('success', 'Added Nasi Goreng to Tuesday dinner.');

        $plan = $user->mealPlans()->first();
        $this->assertSame($recipe->id, $plan->recipe_id);
        $this->assertSame($tuesday, $plan->date->toDateString());
        $this->assertSame(3, $plan->servings);
    }

    public function test_invalid_plan_entries_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('planner.store'), [
            'recipe_id' => 999,
            'date' => 'tomorrow',
            'meal_type' => 'brunch',
            'servings' => 0,
        ])->assertSessionHasErrors(['recipe_id', 'date', 'meal_type', 'servings']);

        $this->assertDatabaseCount('meal_plans', 0);
    }

    public function test_servings_can_be_changed_and_meals_removed(): void
    {
        $plan = MealPlan::factory()->create(['servings' => 2]);

        $this->actingAs($plan->user)->patch(route('planner.update', $plan), ['servings' => 5]);
        $this->assertSame(5, $plan->fresh()->servings);

        $this->actingAs($plan->user)->delete(route('planner.destroy', $plan));
        $this->assertModelMissing($plan);
    }

    public function test_you_cannot_change_someone_elses_plan(): void
    {
        $plan = MealPlan::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->patch(route('planner.update', $plan), ['servings' => 5])->assertForbidden();
        $this->actingAs($stranger)->delete(route('planner.destroy', $plan))->assertForbidden();
        $this->assertModelExists($plan);
    }

    public function test_copy_last_week_and_clear_week(): void
    {
        $user = User::factory()->create();
        $lastMonday = now()->startOfWeek()->subWeek();
        MealPlan::factory()->for($user)->count(3)->create(['date' => $lastMonday]);

        $this->actingAs($user)->post(route('planner.copy-previous'), ['week' => $this->monday()]);
        $this->assertSame(3, $user->mealPlans()->whereDate('date', $this->monday())->count());

        $this->actingAs($user)->post(route('planner.clear'), ['week' => $this->monday()]);
        $this->assertSame(0, $user->mealPlans()->whereDate('date', $this->monday())->count());
        $this->assertSame(3, $user->mealPlans()->count()); // last week is untouched
    }

    public function test_shopping_list_adds_up_the_weeks_ingredients(): void
    {
        $user = User::factory()->create();
        $chicken = Ingredient::create(['name' => 'Chicken breast']);
        foreach ([200, 300] as $grams) {
            $recipe = Recipe::factory()->create(['servings' => 2]);
            $recipe->ingredients()->attach($chicken, ['quantity' => $grams, 'unit' => 'g']);
            MealPlan::factory()->for($user)->for($recipe)->create(['date' => now()->startOfWeek(), 'servings' => 2]);
        }

        $this->actingAs($user)->get(route('shopping-list.index'))
            ->assertOk()
            ->assertSee('Chicken breast')
            ->assertSee('500 g')
            ->assertViewHas('mealCount', 2)
            ->assertViewHas('items', fn ($items) => $items->count() === 1);
    }

    public function test_shopping_list_ticks_are_saved(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('shopping-list.toggle'), ['week' => $this->monday(), 'key' => '12:g', 'checked' => true])
            ->assertOk();
        $this->assertDatabaseHas('shopping_list_checks', ['user_id' => $user->id, 'item_key' => '12:g']);

        // Ticking twice doesn't fail or duplicate.
        $this->actingAs($user)->postJson(route('shopping-list.toggle'), ['week' => $this->monday(), 'key' => '12:g', 'checked' => true])->assertOk();
        $this->assertSame(1, DB::table('shopping_list_checks')->count());

        $this->actingAs($user)->postJson(route('shopping-list.toggle'), ['week' => $this->monday(), 'key' => '12:g', 'checked' => false]);
        $this->assertDatabaseCount('shopping_list_checks', 0);
    }

    public function test_empty_week_shows_a_helpful_message(): void
    {
        $this->actingAs(User::factory()->create())->get(route('shopping-list.index'))
            ->assertOk()
            ->assertSee('No meals planned for this week');
    }

    public function test_guests_cannot_use_the_planner(): void
    {
        $this->get(route('planner.index'))->assertRedirect(route('login'));
        $this->get(route('shopping-list.index'))->assertRedirect(route('login'));
    }
}
