<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\FakesEnvironment;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use FakesEnvironment, RefreshDatabase;

    public function test_lists_in_the_url_do_not_crash_pages(): void
    {
        $this->get('/recipes?q[]=x&category[]=y')->assertOk();
        $this->getJson('/ingredients/suggest?q[]=x')->assertUnprocessable();
        $this->post('/forgot-password', ['email' => ['x']])->assertSessionHasErrors('email');

        $this->actingAs(User::factory()->admin()->create());
        foreach (['/planner?week[]=x', '/shopping-list?week[]=x', '/admin/users?q[]=x', '/admin/recipes?q[]=x'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_forgot_password_does_not_reveal_who_has_an_account(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();
        $message = session('status');
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHasNoErrors();

        $this->assertNotEmpty($message);
        $this->assertSame($message, session('status'));
    }

    public function test_changing_the_password_logs_out_other_devices(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $this->get('/profile')->assertOk();

        // The password is changed on another device.
        User::find($user->id)->update(['password' => 'changed-elsewhere']);
        Auth::forgetGuards();

        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_the_device_that_changed_the_password_stays_logged_in(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $this->put('/password', ['current_password' => 'password', 'password' => 'new-password', 'password_confirmation' => 'new-password'])
            ->assertSessionHasNoErrors();
        Auth::forgetGuards();

        $this->get('/profile')->assertOk();
    }

    public function test_restarting_the_site_does_not_log_the_admin_out(): void
    {
        $admin = fn () => User::firstWhere('email', 'admin@mealmate.test');

        config(['app.demo_password' => 'a-private-value-123']);
        $this->artisan('mealmate:sync-admin')->assertSuccessful();
        $hash = $admin()->password;

        $this->artisan('mealmate:sync-admin')->assertSuccessful();
        $this->assertSame($hash, $admin()->password);

        config(['app.demo_password' => 'another-private-456']);
        $this->artisan('mealmate:sync-admin')->assertSuccessful();
        $this->assertTrue(Hash::check('another-private-456', $admin()->password));
    }

    public function test_login_cookies_are_https_only_in_production(): void
    {
        $secure = fn (string $env) => $this->configFileWithEnv('session', ['APP_ENV' => $env, 'SESSION_SECURE_COOKIE' => null])['secure'];

        $this->assertTrue($secure('production'));
        $this->assertFalse($secure('local'));
    }
}
