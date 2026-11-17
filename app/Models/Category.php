<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory, HasUniqueSlug; // slug follows the name: "Main Course" -> /recipes?category=main-course

    protected $fillable = ['name'];

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }
}
