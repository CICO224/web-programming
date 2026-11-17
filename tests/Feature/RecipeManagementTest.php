<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecipeManagementTest extends TestCase
{
    use RefreshDatabase;

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Garlic Fried Rice',
            'category_id' => Category::factory()->create()->id,
            'description' => 'Simple and tasty.',
            'prep_time' => 5,
            'cook_time' => 10,
            'servings' => 2,
            'difficulty' => 'easy',
            'ingredients' => [
                ['name' => 'Cooked rice', 'quantity' => '400', 'unit' => 'g', 'note' => ''],
                ['name' => 'garlic', 'quantity' => '4', 'unit' => 'clove', 'note' => 'minced'],
                ['name' => 'Salt', 'quantity' => '', 'unit' => 'g', 'note' => 'to taste'],
            ],
            'steps' => ['Fry the garlic.', 'Add the rice and toss.'],
        ], $overrides);
    }

    public function test_guests_must_log_in_to_post_a_recipe(): void
    {
        $this->get(route('recipes.create'))->assertRedirect(route('login'));
        $this->post(route('recipes.store'), $this->validData())->assertRedirect(route('login'));
    }

    public function test_a_user_can_post_a_recipe_with_a_photo(): void
    {
        Storage::fake('public');
        Ingredient::create(['name' => 'Garlic']);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('recipes.store'), $this->validData([
            'image' => UploadedFile::fake()->image('rice.jpg', 800, 600),
        ]));

        $recipe = Recipe::firstOrFail();
        $response->assertRedirect(route('recipes.show', $recipe));

        $this->assertSame($user->id, $recipe->user_id);
        $this->assertSame('garlic-fried-rice', $recipe->slug);
        Storage::disk('public')->assertExists($recipe->image);

        // "garlic" was matched to the existing "Garlic" instead of making a duplicate.
        $this->assertSame(1, Ingredient::where('name', 'Garlic')->count());
        $this->assertSame(['Cooked rice', 'Garlic', 'Salt'], $recipe->ingredients->pluck('name')->all());

        // An empty amount is saved as "to taste": no quantity and no unit.
        $salt = $recipe->ingredients->firstWhere('name', 'Salt')->pivot;
        $this->assertNull($salt->quantity);
        $this->assertNull($salt->unit);

        $this->assertSame(['Fry the garlic.', 'Add the rice and toss.'], $recipe->steps->pluck('instruction')->all());
    }

    public function test_anyone_can_view_a_recipe(): void
    {
        $recipe = Recipe::factory()->create(['title' => 'Mango Sticky Rice']);
        $recipe->ingredients()->attach(Ingredient::create(['name' => 'Mango']), ['quantity' => 0.5, 'unit' => 'pcs']);
        $recipe->steps()->create(['position' => 1, 'instruction' => 'Slice the mango.']);

        $this->get(route('recipes.show', $recipe))
            ->assertOk()
            ->assertSee('Mango Sticky Rice')
            ->assertSee('½ pcs')
            ->assertSee('Slice the mango.')
            ->assertDontSee('Edit recipe');
    }

    public function test_invalid_recipes_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('recipes.store'), $this->validData([
                'title' => '',
                'ingredients' => [],
                'steps' => [''],
                'difficulty' => 'impossible',
            ]))
            ->assertSessionHasErrors(['title', 'ingredients', 'steps.0', 'difficulty']);

        $this->assertDatabaseCount('recipes', 0);
    }

    public function test_the_owner_can_update_their_recipe(): void
    {
        $recipe = Recipe::factory()->create();
        $recipe->steps()->create(['position' => 1, 'instruction' => 'Old step']);

        $this->actingAs($recipe->user)
            ->put(route('recipes.update', $recipe), $this->validData(['title' => 'Better Fried Rice', 'steps' => ['New step']]))
            ->assertRedirect(route('recipes.show', $recipe));

        $recipe->refresh();
        $this->assertSame('Better Fried Rice', $recipe->title);
        $this->assertSame(['New step'], $recipe->steps->pluck('instruction')->all());
        $this->assertCount(3, $recipe->ingredients);
    }

    public function test_replacing_a_photo_deletes_the_old_file(): void
    {
        Storage::fake('public');
        $recipe = Recipe::factory()->create(['image' => UploadedFile::fake()->image('old.jpg')->store('recipes', 'public')]);
        $oldPath = $recipe->image;

        $this->actingAs($recipe->user)->put(route('recipes.update', $recipe), $this->validData([
            'image' => UploadedFile::fake()->image('new.jpg'),
        ]));

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($recipe->fresh()->image);
    }

    public function test_other_users_cannot_edit_or_delete_a_recipe(): void
    {
        $recipe = Recipe::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('recipes.edit', $recipe))->assertForbidden();
        $this->actingAs($stranger)->put(route('recipes.update', $recipe), $this->validData())->assertForbidden();
        $this->actingAs($stranger)->delete(route('recipes.destroy', $recipe))->assertForbidden();

        $this->assertModelExists($recipe);
    }

    public function test_an_admin_can_edit_and_delete_any_recipe(): void
    {
        $recipe = Recipe::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('recipes.edit', $recipe))->assertOk();
        $this->actingAs($admin)->delete(route('recipes.destroy', $recipe))->assertRedirect(route('recipes.mine'));

        $this->assertModelMissing($recipe);
    }

    public function test_deleting_a_recipe_removes_its_photo(): void
    {
        Storage::fake('public');
        $recipe = Recipe::factory()->create(['image' => UploadedFile::fake()->image('dish.jpg')->store('recipes', 'public')]);
        $path = $recipe->image;

        $this->actingAs($recipe->user)->delete(route('recipes.destroy', $recipe));

        Storage::disk('public')->assertMissing($path);
    }

    public function test_my_recipes_only_lists_my_own(): void
    {
        $user = User::factory()->create();
        Recipe::factory()->for($user)->create(['title' => 'Mine']);
        Recipe::factory()->create(['title' => 'Someone else']);

        $this->actingAs($user)->get(route('recipes.mine'))
            ->assertOk()
            ->assertSee('Mine')
            ->assertDontSee('Someone else');
    }
}
