<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Save the logged-in user's review. Each user has at most one review
     * per recipe, so posting again updates the existing one.
     */
    public function store(Request $request, Recipe $recipe): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'rating.required' => __('Pick a star rating from 1 to 5.'),
        ]);

        $review = $recipe->reviews()->where('user_id', $request->user()->id)->first()
            ?? $recipe->reviews()->make();

        $isNew = ! $review->exists;
        $review->user()->associate($request->user());
        $review->fill($data)->save();

        return redirect(route('recipes.show', $recipe).'#reviews')
            ->with('success', $isNew ? __('Thanks for your review!') : __('Your review has been updated.'));
    }

    public function destroy(Review $review): RedirectResponse
    {
        $recipe = $review->recipe;
        $review->delete();

        return redirect(route('recipes.show', $recipe).'#reviews')
            ->with('success', __('Review deleted.'));
    }
}
