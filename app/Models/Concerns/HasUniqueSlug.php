<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Gives a model a unique URL-friendly "slug" column, e.g.
 * "Nasi Goreng" -> "nasi-goreng", or "nasi-goreng-2" if that is taken.
 *
 * The model says which column the slug is made from, and whether the
 * slug should follow that column when it changes:
 *
 *     protected string $slugFrom = 'title';
 *     protected bool $slugFollowsSource = false;
 */
trait HasUniqueSlug
{
    protected static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model) {
            $source = $model->slugFrom ?? 'name';
            $follows = $model->slugFollowsSource ?? true;

            if (blank($model->slug) || ($follows && $model->isDirty($source))) {
                $model->slug = $model->uniqueSlug((string) $model->{$source});
            }
        });
    }

    public function uniqueSlug(string $text): string
    {
        $base = Str::slug($text) ?: Str::snake(class_basename($this));
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($this->exists, fn ($q) => $q->whereKeyNot($this->getKey()))->exists()) {
            $slug = "{$base}-".$i++;
        }

        return $slug;
    }

    /** Use the slug in URLs: /recipes/nasi-goreng instead of /recipes/1. */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
