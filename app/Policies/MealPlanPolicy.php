<?php

namespace App\Policies;

use App\Models\MealPlan;
use App\Models\User;

/** Meal plans are private: only their owner can change them. */
class MealPlanPolicy
{
    public function update(User $user, MealPlan $mealPlan): bool
    {
        return $user->id === $mealPlan->user_id;
    }

    public function delete(User $user, MealPlan $mealPlan): bool
    {
        return $this->update($user, $mealPlan);
    }
}
