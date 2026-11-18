<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     */
    public function store(Request $request): RedirectResponse
    {
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        // A blocked PATCH/DELETE is not replayed: Laravel sends the user back to the previous page.
        // Say so, otherwise the action seems to have silently vanished.
        $wasInterrupted = $request->session()->has('url.intended');

        $redirect = redirect()->intended(route('dashboard', absolute: false));

        return $wasInterrupted ? $redirect->with('success', 'Password confirmed. Please repeat the change.') : $redirect;
    }
}
