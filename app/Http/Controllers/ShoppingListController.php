<?php

namespace App\Http\Controllers;

use App\Services\ShoppingListBuilder;
use App\Support\Week;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ShoppingListController extends Controller
{
    public function __construct(private ShoppingListBuilder $builder) {}

    public function index(Request $request): View
    {
        return view('shopping-list.index', $this->listData($request));
    }

    /** The same list as a PDF file to download, print or send to your phone. */
    public function pdf(Request $request): Response
    {
        $data = $this->listData($request);

        return Pdf::loadView('shopping-list.pdf', $data)
            ->setPaper('a4')
            ->download('shopping-list-'.$data['weekStart']->toDateString().'.pdf');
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
    public function reset(Request $request): RedirectResponse
    {
        $weekStart = Week::start($request->input('week'));

        $this->checksQuery($request, $weekStart)->delete();

        return redirect()->route('shopping-list.index', ['week' => $weekStart->toDateString()]);
    }

    /** Everything the page and the PDF show for the week in ?week=. */
    private function listData(Request $request): array
    {
        $weekStart = Week::start($request->query('week'));

        $plans = $request->user()->mealPlans()
            ->with('recipe.ingredients')
            ->inWeek($weekStart)
            ->orderBy('date')
            ->get();

        return [
            'weekStart' => $weekStart,
            'weekLabel' => Week::label($weekStart),
            'items' => $this->builder->build($plans),
            'checked' => $this->checksQuery($request, $weekStart)->pluck('item_key')->all(),
            'mealCount' => $plans->count(),
            'recipeTitles' => $plans->pluck('recipe.title')->unique()->sort()->values(),
        ];
    }

    private function checksQuery(Request $request, CarbonImmutable $weekStart)
    {
        return DB::table('shopping_list_checks')
            ->where('user_id', $request->user()->id)
            ->where('week_start', $weekStart->toDateString());
    }
}
