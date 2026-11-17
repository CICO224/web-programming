<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('recipes')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:categories,name'],
        ]);

        Category::create(['name' => $data['name'], 'slug' => $this->uniqueSlug($data['name'])]);

        return back()->with('success', "Category \"{$data['name']}\" added.");
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validateWithBag("category{$category->id}", [
            'name' => ['required', 'string', 'max:50', Rule::unique('categories', 'name')->ignore($category)],
        ]);

        $category->update(['name' => $data['name'], 'slug' => $this->uniqueSlug($data['name'], $category)]);

        return back()->with('success', 'Category renamed.');
    }

    /** Recipes in a deleted category are kept, just without a category. */
    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->recipes()->count();
        $category->delete();

        return back()->with('success', "Category \"{$category->name}\" deleted."
            .($count ? " Its {$count} ".Str::plural('recipe', $count).' now have no category.' : ''));
    }

    private function uniqueSlug(string $name, ?Category $ignore = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $i = 2;

        while (Category::where('slug', $slug)->when($ignore, fn ($q) => $q->whereKeyNot($ignore->id))->exists()) {
            $slug = "{$base}-".$i++;
        }

        return $slug;
    }
}
