<?php

namespace App\Policies;

use App\Models\Recipe;
use App\Models\User;

/**
 * Who may change a recipe: the person who posted it, or an admin.
 * Laravel finds this class automatically because it is named RecipePolicy.
 */
class RecipePolicy
{
    public function update(User $user, Recipe $recipe): bool
    {
        return $user->id === $recipe->user_id || $user->isAdmin();
    }

    public function delete(User $user, Recipe $recipe): bool
    {
        return $this->update($user, $recipe);
    }

    /** You can review anyone's recipe except your own. */
    public function review(User $user, Recipe $recipe): bool
    {
        return $user->id !== $recipe->user_id;
    }
}
