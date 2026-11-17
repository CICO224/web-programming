<?php

namespace App\Models;

use App\Enums\MealType;
use Carbon\CarbonInterface;
use Database\Factories\MealPlanFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One recipe placed in one slot of the weekly planner (a day + a meal). */
class MealPlan extends Model
{
    /** @use HasFactory<MealPlanFactory> */
    use HasFactory;

    protected $fillable = ['recipe_id', 'date', 'meal_type', 'servings'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'meal_type' => MealType::class,
            'servings' => 'integer',
        ];
    }

    /** Meals from Monday $weekStart to the Sunday after it. */
    public function scopeInWeek(Builder $query, CarbonInterface $weekStart): Builder
    {
        return $query
            ->whereDate('date', '>=', $weekStart->toDateString())
            ->whereDate('date', '<=', $weekStart->copy()->addDays(6)->toDateString());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }
}
