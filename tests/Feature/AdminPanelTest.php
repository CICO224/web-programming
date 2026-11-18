<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_normal_users_and_guests_cannot_open_the_admin_panel(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs(User::factory()->create())->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_every_admin_page_loads_with_demo_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@mealmate.test')->first();

        foreach (['dashboard', 'users.index', 'recipes.index', 'categories.index', 'ingredients.index', 'reviews.index'] as $page) {
            $this->actingAs($admin)->get(route("admin.{$page}"))->assertOk();
        }

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertSee('Recipes per category')
            ->assertSee('data-chart', false);
    }

    /** The admin's password was just re-confirmed, as the "admin" test user's password is always 'password' (see UserFactory). */
    private function withConfirmedPassword(): static
    {
        $this->withSession(['auth.password_confirmed_at' => time()]);

        return $this;
    }

    public function test_admin_can_change_roles_but_not_their_own(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->withConfirmedPassword()->patch(route('admin.users.role', $user), ['role' => 'admin']);
        $this->assertSame(Role::Admin, $user->fresh()->role);

        $this->actingAs($this->admin)->withConfirmedPassword()->patch(route('admin.users.role', $this->admin), ['role' => 'user'])
            ->assertSessionHas('error');
        $this->assertSame(Role::Admin, $this->admin->fresh()->role);
    }

    public function test_admin_can_delete_a_user_and_their_recipes(): void
    {
        $user = User::factory()->create();
        $recipe = Recipe::factory()->for($user)->create();

        $this->actingAs($this->admin)->withConfirmedPassword()->delete(route('admin.users.destroy', $user));

        $this->assertModelMissing($user);
        $this->assertModelMissing($recipe);

        $this->actingAs($this->admin)->withConfirmedPassword()->delete(route('admin.users.destroy', $this->admin))->assertSessionHas('error');
        $this->assertModelExists($this->admin);
    }

    public function test_role_change_and_user_delete_require_a_recently_confirmed_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->patch(route('admin.users.role', $user), ['role' => 'admin'])
            ->assertRedirect(route('password.confirm'));
        $this->assertSame(Role::User, $user->fresh()->role);

        $this->actingAs($this->admin)->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('password.confirm'));
        $this->assertModelExists($user);
    }

    public function test_admin_can_manage_categories(): void
    {
        $this->actingAs($this->admin)->post(route('admin.categories.store'), ['name' => 'Vegetarian']);
        $category = Category::where('name', 'Vegetarian')->firstOrFail();
        $this->assertSame('vegetarian', $category->slug);

        $this->actingAs($this->admin)->put(route('admin.categories.update', $category), ['name' => 'Vegan']);
        $this->assertSame('vegan', $category->fresh()->slug);

        // Deleting a category keeps its recipes.
        $recipe = Recipe::factory()->for($category)->create();
        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $category->fresh()));
        $this->assertModelMissing($category);
        $this->assertNull($recipe->fresh()->category_id);
    }

    public function test_merging_ingredients_moves_recipes_over(): void
    {
        $tomato = Ingredient::create(['name' => 'Tomato']);
        $tomatoes = Ingredient::create(['name' => 'Tomatoes']);
        $recipe = Recipe::factory()->create();
        $recipe->ingredients()->attach($tomatoes, ['quantity' => 2, 'unit' => 'pcs']);

        $this->actingAs($this->admin)->post(route('admin.ingredients.merge', $tomatoes), ['target_id' => $tomato->id]);

        $this->assertModelMissing($tomatoes);
        $this->assertSame(['Tomato'], $recipe->fresh()->ingredients->pluck('name')->all());
    }

    public function test_used_ingredients_cannot_be_deleted(): void
    {
        $garlic = Ingredient::create(['name' => 'Garlic']);
        Recipe::factory()->create()->ingredients()->attach($garlic);

        $this->actingAs($this->admin)->delete(route('admin.ingredients.destroy', $garlic))->assertSessionHas('error');
        $this->assertModelExists($garlic);
    }

    public function test_admin_can_delete_reviews_and_recipes(): void
    {
        $review = Review::factory()->create();
        $this->actingAs($this->admin)->delete(route('admin.reviews.destroy', $review));
        $this->assertModelMissing($review);

        $recipe = Recipe::factory()->create();
        $this->actingAs($this->admin)->delete(route('admin.recipes.destroy', $recipe));
        $this->assertModelMissing($recipe);
    }
}
