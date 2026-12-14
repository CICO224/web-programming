<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeekFourFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_friendly_error_pages(): void
    {
        $this->get('/recipes/this-recipe-does-not-exist')
            ->assertNotFound()
            ->assertSee("We couldn't find that page");

        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))
            ->assertForbidden()
            ->assertSee("You can't open this page");
    }

    public function test_seed_demo_command_only_runs_on_an_empty_database(): void
    {
        $this->artisan('mealmate:seed-demo')->assertSuccessful();
        $this->assertSame(14, Recipe::count());
        $this->assertNotNull(User::where('email', 'sari@mealmate.test')->first());

        // Running it again (e.g. on the next deploy) adds nothing.
        $this->artisan('mealmate:seed-demo')->expectsOutputToContain('already has users')->assertSuccessful();
        $this->assertSame(14, Recipe::count());
    }

    public function test_demo_password_comes_from_config(): void
    {
        config(['app.demo_password' => 'secret-demo']);
        $this->seed(DatabaseSeeder::class);

        $this->post(route('login'), ['email' => 'user@mealmate.test', 'password' => 'secret-demo']);
        $this->assertAuthenticated();
    }

    public function test_seed_demo_refuses_a_weak_or_missing_demo_password_in_production(): void
    {
        $this->app['env'] = 'production';
        config(['app.demo_password' => 'password']);

        $this->artisan('mealmate:seed-demo')->assertFailed();
        $this->assertSame(0, User::count());

        config(['app.demo_password' => '']);
        $this->artisan('mealmate:seed-demo')->assertFailed();
        $this->assertSame(0, User::count());
    }

    public function test_seed_demo_runs_in_production_with_a_strong_demo_password(): void
    {
        $this->app['env'] = 'production';
        config(['app.demo_password' => 'a-strong-private-password']);

        $this->artisan('mealmate:seed-demo')->assertSuccessful();
        $this->assertNotNull(User::where('email', 'admin@mealmate.test')->first());
    }
}
