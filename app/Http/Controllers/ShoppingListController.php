<?php

namespace App\Http\Controllers;

use App\Services\ShoppingListBuilder;
use App\Support\Week;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ShoppingListController extends Controller
{
    public function index(Request $request, ShoppingListBuilder $builder): View
    {
        $user = $request->user();
        $weekStart = Week::start($request->query('week'));

        $plans = $user->mealPlans()
            ->with('recipe.ingredients')
            ->inWeek($weekStart)
            ->orderBy('date')
            ->get();

        $checked = DB::table('shopping_list_checks')
            ->where('user_id', $user->id)
            ->where('week_start', $weekStart->toDateString())
            ->pluck('item_key')
            ->all();

        return view('shopping-list.index', [
            'weekStart' => $weekStart,
            'weekLabel' => Week::label($weekStart),
            'items' => $builder->build($plans),
            'checked' => $checked,
            'mealCount' => $plans->count(),
            'recipeTitles' => $plans->pluck('recipe.title')->unique()->sort()->values(),
        ]);
    }

    /** Tick or untick one item. Called in the background by the checkbox. */
    public function toggle(Request $request): JsonResponse
    {
        $data = $request->validate([
            'week' => ['required', 'date_format:Y-m-d'],
            'key' => ['required', 'string', 'max:50', 'regex:/^\d+:[a-z]+$/'],
            'checked' => ['required', 'boolean'],
        ]);

        $row = [
            'user_id' => $request->user()->id,
            'week_start' => Week::start($data['week'])->toDateString(),
            'item_key' => $data['key'],
        ];

        if ($data['checked']) {
            DB::table('shopping_list_checks')->insertOrIgnore($row + ['created_at' => now(), 'updated_at' => now()]);
        } else {
            DB::table('shopping_list_checks')->where($row)->delete();
        }

        return response()->json(['checked' => (bool) $data['checked']]);
    }

    /** Untick everything for the week. */
    public function reset(Request $request)
    {
        $weekStart = Week::start($request->input('week'));

        DB::table('shopping_list_checks')
            ->where('user_id', $request->user()->id)
            ->where('week_start', $weekStart->toDateString())
            ->delete();

        return redirect()->route('shopping-list.index', ['week' => $weekStart->toDateString()]);
    }
}
