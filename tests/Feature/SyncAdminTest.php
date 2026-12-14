<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SyncAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_the_admin_when_other_users_already_exist(): void
    {
        User::factory()->create();
        config(['app.demo_password' => 'tomato-basil-2026']);

        $this->artisan('mealmate:sync-admin')->assertSuccessful();

        $admin = User::where('email', 'admin@mealmate.test')->firstOrFail();
        $this->assertSame(Role::Admin, $admin->role);
        $this->assertTrue(Hash::check('tomato-basil-2026', $admin->password));
    }

    public function test_it_updates_an_existing_admin_password(): void
    {
        User::factory()->admin()->create(['email' => 'admin@mealmate.test', 'password' => Hash::make('old-password-1')]);
        config(['app.demo_password' => 'new-password-for-demo']);

        $this->artisan('mealmate:sync-admin')->assertSuccessful();

        $this->assertTrue(Hash::check('new-password-for-demo', User::where('email', 'admin@mealmate.test')->value('password')));
    }

    public function test_it_refuses_a_weak_password_in_production(): void
    {
        $this->app['env'] = 'production';
        config(['app.demo_password' => 'password']);

        $this->artisan('mealmate:sync-admin')->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'admin@mealmate.test']);
    }
}
