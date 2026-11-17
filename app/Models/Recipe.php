<?php

namespace App\Models;

use App\Enums\Difficulty;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Recipe extends Model
{
    /** @use HasFactory<\Database\Factories\RecipeFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'description',
        'image',
        'prep_time',
        'cook_time',
        'servings',
        'difficulty',
    ];

    protected function casts(): array
    {
        return [
            'difficulty' => Difficulty::class,
            'prep_time' => 'integer',
            'cook_time' => 'integer',
            'servings' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Build the URL slug from the title when a recipe is first created.
        static::creating(function (Recipe $recipe) {
            if (blank($recipe->slug)) {
                $recipe->slug = static::uniqueSlug($recipe->title);
            }
        });
    }

    /** "Nasi Goreng" -> "nasi-goreng", or "nasi-goreng-2" if that is taken. */
    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'recipe';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    /** Use the slug in URLs: /recipes/nasi-goreng instead of /recipes/1. */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ---------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------

    /** The user who posted the recipe. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function steps(): HasMany
    {
        return $this->hasMany(RecipeStep::class)->orderBy('position');
    }

    /** Ingredients with the amount stored on the pivot table. */
    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class)
            ->using(IngredientRecipe::class)
            ->withPivot(['id', 'quantity', 'unit', 'note', 'position'])
            ->orderByPivot('position');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->latest();
    }

    /** Users who saved this recipe. */
    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function mealPlans(): HasMany
    {
        return $this->hasMany(MealPlan::class);
    }

    // ---------------------------------------------------------------
    // Query scopes
    // ---------------------------------------------------------------

    /**
     * Adds reviews_avg_rating, reviews_count and favorited_by_count.
     * Pass the logged-in user to also get is_favorited (true/false) for them.
     */
    public function scopeWithStats(Builder $query, ?User $viewer = null): Builder
    {
        $query->withAvg('reviews', 'rating')
            ->withCount(['reviews', 'favoritedBy']);

        if ($viewer) {
            $query->withExists(['favoritedBy as is_favorited' => fn (Builder $q) => $q->whereKey($viewer->id)]);
        }

        return $query;
    }

    /** Search by title, description or ingredient name ("chicken" finds Soto Ayam). */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('title', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orWhereHas('ingredients', fn (Builder $i) => $i->where('name', 'like', $like));
        });
    }

    /** Only recipes that take at most this many minutes in total. */
    public function scopeMaxTime(Builder $query, ?int $minutes): Builder
    {
        return $minutes ? $query->whereRaw('prep_time + cook_time <= ?', [$minutes]) : $query;
    }

    /** Sort by one of the options on the Browse page. Needs withStats() first. */
    public function scopeSortBy(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'top-rated' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            'popular' => $query->orderByDesc('favorited_by_count')->latest(),
            'quickest' => $query->orderByRaw('prep_time + cook_time')->latest(),
            default => $query->latest()->orderByDesc('id'),
        };
    }

    // ---------------------------------------------------------------
    // Accessors
    // ---------------------------------------------------------------

    /** $recipe->total_time, in minutes. */
    protected function totalTime(): Attribute
    {
        return Attribute::get(fn () => $this->prep_time + $this->cook_time);
    }

    /** $recipe->image_url, or null when the recipe has no photo. */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image ? Storage::url($this->image) : null);
    }
}
