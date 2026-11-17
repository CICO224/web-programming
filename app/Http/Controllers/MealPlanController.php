<?php

namespace App\Http\Controllers;

use App\Enums\MealType;
use App\Models\MealPlan;
use App\Models\Recipe;
use App\Support\Week;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MealPlanController extends Controller
{
    /** The weekly planner grid: 7 days x 4 meals. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $weekStart = Week::start($request->query('week'));
        $days = collect(range(0, 6))->map(fn (int $i) => $weekStart->addDays($i));

        $plans = $user->mealPlans()
            ->with('recipe')
            ->inWeek($weekStart)
            ->orderBy('id')
            ->get();

        // Recipes for the "Add a recipe" picker: favorites first, then my own, then the rest.
        $pickerRecipes = Recipe::query()
            ->withStats($user)
            ->orderByDesc('is_favorited')
            ->orderByRaw('CASE WHEN user_id = ? THEN 0 ELSE 1 END', [$user->id])
            ->orderBy('title')
            ->limit(300)
            ->get()
            ->map(fn (Recipe $r) => [
                'id' => $r->id,
                'title' => $r->title,
                'servings' => $r->servings,
                'time' => $r->total_time,
                'image' => $r->image_url,
                'favorite' => (bool) $r->is_favorited,
                'mine' => $r->user_id === $user->id,
            ]);

        return view('planner.index', [
            'weekStart' => $weekStart,
            'weekLabel' => Week::label($weekStart),
            'days' => $days,
            'mealTypes' => MealType::cases(),
            // e.g. $slots['2026-11-16']['dinner'] = [MealPlan, MealPlan]
            'slots' => $plans->groupBy([fn ($p) => $p->date->toDateString(), fn ($p) => $p->meal_type->value]),
            'mealCount' => $plans->count(),
            'pickerRecipes' => $pickerRecipes,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'recipe_id' => ['required', 'integer', 'exists:recipes,id'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.now()->subYear()->toDateString(), 'before_or_equal:'.now()->addYear()->toDateString()],
            'meal_type' => ['required', Rule::enum(MealType::class)],
            'servings' => ['required', 'integer', 'min:1', 'max:50'],
        ], [
            'recipe_id.required' => 'Choose a recipe first.',
        ]);

        $plan = $request->user()->mealPlans()->create($data);
        $plan->load('recipe');

        return redirect()
            ->route('planner.index', ['week' => Week::start($data['date'])->toDateString()])
            ->with('success', "Added {$plan->recipe->title} to {$plan->date->format('l')} {$plan->meal_type->value}.");
    }

    /** Change the number of servings for one planned meal. */
    public function update(Request $request, MealPlan $mealPlan): RedirectResponse
    {
        $data = $request->validate(['servings' => ['required', 'integer', 'min:1', 'max:50']]);
        $mealPlan->update($data);

        return redirect()->route('planner.index', ['week' => Week::start($mealPlan->date->toDateString())->toDateString()]);
    }

    public function destroy(MealPlan $mealPlan): RedirectResponse
    {
        $week = Week::start($mealPlan->date->toDateString())->toDateString();
        $mealPlan->delete();

        return redirect()->route('planner.index', ['week' => $week]);
    }

    /**
     * Copy every meal from the previous week into this week. Meals that are
     * already there are skipped, so clicking twice doesn't double the plan.
     */
    public function copyPreviousWeek(Request $request): RedirectResponse
    {
        $user = $request->user();
        $weekStart = Week::start($request->input('week'));
        $slotKey = fn (MealPlan $p) => $p->recipe_id.'|'.$p->date->toDateString().'|'.$p->meal_type->value;

        $existing = $user->mealPlans()->inWeek($weekStart)->get()->map($slotKey);
        $previous = $user->mealPlans()->inWeek($weekStart->subWeek())->get();
        $copied = 0;

        foreach ($previous as $plan) {
            $copy = $plan->replicate(['created_at', 'updated_at']);
            $copy->date = $plan->date->copy()->addWeek();

            if (! $existing->contains($slotKey($copy))) {
                $copy->save();
                $copied++;
            }
        }

        $message = match (true) {
            $previous->isEmpty() => 'Last week was empty, so there was nothing to copy.',
            $copied === 0 => 'Everything from last week is already in this week.',
            default => "Copied {$copied} ".str('meal')->plural($copied).' from last week.',
        };

        return redirect()->route('planner.index', ['week' => $weekStart->toDateString()])
            ->with('success', $message);
    }

    /** Remove every meal in the given week. */
    public function clearWeek(Request $request): RedirectResponse
    {
        $weekStart = Week::start($request->input('week'));

        $deleted = $request->user()->mealPlans()
            ->inWeek($weekStart)
            ->delete();

        return redirect()->route('planner.index', ['week' => $weekStart->toDateString()])
            ->with('success', "Cleared {$deleted} ".str('meal')->plural($deleted).' from this week.');
    }
}
