<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStepUpTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_a_confirmation_older_than_ten_minutes_is_not_enough(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->withSession(['auth.password_confirmed_at' => time() - 601])
            ->patch(route('admin.users.role', $user), ['role' => 'admin'])
            ->assertRedirect(route('password.confirm'));
        $this->assertSame(Role::User, $user->fresh()->role);

        $this->actingAs($this->admin)->withSession(['auth.password_confirmed_at' => time() - 601])
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('password.confirm'));
        $this->assertModelExists($user);
    }

    public function test_a_confirmation_within_ten_minutes_is_accepted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->withSession(['auth.password_confirmed_at' => time() - 540])
            ->patch(route('admin.users.role', $user), ['role' => 'admin']);

        $this->assertSame(Role::Admin, $user->fresh()->role);
    }

    public function test_the_global_three_hour_timeout_does_not_apply_to_these_routes(): void
    {
        $this->assertSame(10800, (int) config('auth.password_timeout'));

        $user = User::factory()->create();

        // 1 hour ago: valid for the 3h default, but too old for the 10 minute step-up.
        $this->actingAs($this->admin)->withSession(['auth.password_confirmed_at' => time() - 3600])
            ->patch(route('admin.users.role', $user), ['role' => 'admin'])
            ->assertRedirect(route('password.confirm'));
    }

    public function test_confirming_after_a_blocked_change_tells_the_admin_to_repeat_it(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->from(route('admin.users.index'))
            ->patch(route('admin.users.role', $user), ['role' => 'admin'])
            ->assertRedirect(route('password.confirm'));

        $this->actingAs($this->admin)->post(route('password.confirm'), ['password' => 'password'])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success', 'Password confirmed. Please repeat the change.');

        // Nothing was changed by the confirmation itself.
        $this->assertSame(Role::User, $user->fresh()->role);
    }

    public function test_confirming_without_an_interrupted_action_flashes_nothing(): void
    {
        $this->actingAs($this->admin)->post(route('password.confirm'), ['password' => 'password'])
            ->assertSessionMissing('success');
    }
}
