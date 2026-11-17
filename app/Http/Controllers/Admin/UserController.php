<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $users = User::query()
            ->withCount(['recipes', 'reviews'])
            ->when($search, fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    /** Make someone an admin, or a normal user again. */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', Rule::enum(Role::class)]]);

        if ($user->is($request->user())) {
            return back()->with('error', "You can't change your own role, so there is always at least one admin.");
        }

        $user->role = Role::from($data['role']);
        $user->save();

        return back()->with('success', "{$user->name} is now ".($user->isAdmin() ? 'an admin.' : 'a normal user.'));
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', "You can't delete your own account from here. Use Account settings instead.");
        }

        // Their recipes, reviews and plans are removed by the database (cascade),
        // but uploaded photos need deleting by hand.
        $files = $user->recipes()->whereNotNull('image')->pluck('image')->push($user->avatar)->filter();
        $user->delete();
        Storage::disk('public')->delete($files->all());

        return back()->with('success', "{$user->name} and their recipes were deleted.");
    }
}
