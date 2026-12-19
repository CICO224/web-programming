<?php

namespace Tests\Feature\Auth;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GithubProvider;
use Laravel\Socialite\Two\User as GithubUser;
use Mockery;
use Tests\TestCase;

class GithubLoginTest extends TestCase
{
    use RefreshDatabase;

    private function configure(): void
    {
        config(['services.github.client_id' => 'test-id', 'services.github.client_secret' => 'test-secret']);
    }

    private function fakeGithubUser(?string $email = 'octo@example.com', string $id = '42'): void
    {
        $this->configure();
        $user = (new GithubUser)->map(['id' => $id, 'nickname' => 'octo', 'name' => 'Octo Cat', 'email' => $email]);
        $provider = Mockery::mock(GithubProvider::class);
        $provider->shouldReceive('user')->andReturn($user);
        Socialite::shouldReceive('driver')->with('github')->andReturn($provider);
    }

    public function test_it_is_hidden_until_configured(): void
    {
        config(['services.github.client_id' => null, 'services.github.client_secret' => null]);

        $this->get('/login')->assertDontSee('Continue with GitHub');
        $this->get('/auth/github')->assertNotFound();
        $this->get('/auth/github/callback?code=x')->assertNotFound();
    }

    public function test_the_button_leads_to_github(): void
    {
        $this->configure();

        $this->get('/login')->assertSee('Continue with GitHub');
        $location = $this->get('/auth/github')->assertRedirect()->headers->get('Location');
        $this->assertStringStartsWith('https://github.com/login/oauth/authorize', $location);
        $this->assertStringContainsString('state=', $location);
    }

    public function test_a_new_github_user_gets_a_normal_account(): void
    {
        $this->fakeGithubUser();

        $this->get('/auth/github/callback?code=x')->assertRedirect('/dashboard');

        $user = User::firstWhere('email', 'octo@example.com');
        $this->assertAuthenticatedAs($user);
        $this->assertSame('42', $user->github_id);
        $this->assertSame(Role::User, $user->role);
        $this->assertNull($user->password);
    }

    public function test_a_returning_github_user_is_recognised_even_after_changing_email(): void
    {
        $user = User::factory()->create(['email' => 'other@example.com']);
        $user->forceFill(['github_id' => '42'])->save();
        $this->fakeGithubUser();

        $this->get('/auth/github/callback?code=x')->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_it_never_takes_over_an_existing_account_with_the_same_email(): void
    {
        $user = User::factory()->create(['email' => 'octo@example.com']);
        $this->fakeGithubUser('Octo@Example.com');

        $this->get('/auth/github/callback?code=x')->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertNull($user->refresh()->github_id);
    }

    public function test_a_missing_email_or_cancelling_fails_safely(): void
    {
        $this->fakeGithubUser(null);

        $this->get('/auth/github/callback?code=x')->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->get('/auth/github/callback?error=access_denied')->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_a_forged_callback_is_rejected(): void
    {
        $this->configure();

        $this->get('/auth/github/callback?code=x&state=forged')->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_a_passwordless_user_can_set_a_password(): void
    {
        $user = User::factory()->create(['password' => null]);

        $this->actingAs($user)->get('/profile')->assertOk()->assertDontSee('Current Password');
        $this->put('/password', ['password' => 'new-password', 'password_confirmation' => 'new-password'])
            ->assertSessionHasNoErrors();
        $this->assertNotNull($user->refresh()->password);
    }

    public function test_a_passwordless_user_confirms_account_deletion_with_their_email(): void
    {
        $user = User::factory()->create(['password' => null]);

        $this->actingAs($user)->delete('/profile', ['password' => 'wrong@example.com'])
            ->assertSessionHasErrorsIn('userDeletion', 'password');
        $this->delete('/profile', ['password' => $user->email])->assertRedirect('/');
        $this->assertModelMissing($user);
    }

    public function test_password_login_does_not_work_for_passwordless_accounts(): void
    {
        $user = User::factory()->create(['password' => null]);

        $this->post('/login', ['email' => $user->email, 'password' => 'anything']);

        $this->assertGuest();
    }
}
