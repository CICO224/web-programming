<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GithubUser;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirect;

/** "Continue with GitHub". Only available when GITHUB_CLIENT_ID and GITHUB_CLIENT_SECRET are set. */
class GithubController extends Controller
{
    public static function isConfigured(): bool
    {
        return filled(config('services.github.client_id')) && filled(config('services.github.client_secret'));
    }

    public function redirect(): SymfonyRedirect
    {
        abort_unless(self::isConfigured(), 404);

        return Socialite::driver('github')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        abort_unless(self::isConfigured(), 404);

        // No code means the visitor pressed "Cancel" on GitHub.
        if (! $request->filled('code')) {
            return $this->failed(__('GitHub login was cancelled.'));
        }

        try {
            $github = Socialite::driver('github')->user();
        } catch (InvalidStateException|GuzzleException) {
            return $this->failed(__('GitHub login did not work. Please try again.'));
        }

        $user = User::firstWhere('github_id', $github->getId());

        if (! $user) {
            $email = Str::lower((string) $github->getEmail());

            if ($email === '') {
                return $this->failed(__('Your GitHub account has no verified email address, so we could not create an account.'));
            }

            // Never link to an existing account by email alone: MealMate doesn't verify emails,
            // so someone could register your address first and then share your account.
            if (User::where('email', $email)->exists()) {
                return $this->failed(__('An account with this email already exists. Log in with your password instead.'));
            }

            $user = $this->register($github, $email);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /** New GitHub users have no password; they can add one in their account settings. */
    private function register(GithubUser $github, string $email): User
    {
        $user = new User([
            'name' => Str::limit($github->getName() ?: $github->getNickname() ?: 'GitHub user', 255, ''),
            'email' => $email,
        ]);
        $user->forceFill(['github_id' => $github->getId(), 'email_verified_at' => now()])->save();

        return $user;
    }

    private function failed(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}
