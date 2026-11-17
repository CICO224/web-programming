<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Services\RecipeMatcher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WhatCanICookController extends Controller
{
    public function __invoke(Request $request, RecipeMatcher $matcher): View
    {
        // ?have[]=Garlic&have[]=Egg
        $have = collect((array) $request->query('have', []))
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->map(fn (string $value) => mb_substr(trim($value), 0, 50))
            ->unique()
            ->take(20)
            ->values()
            ->all();

        return view('what-can-i-cook', [
            'have' => $have,
            'results' => $have ? $matcher->match($have, $request->user()) : collect(),
            'ingredientNames' => Ingredient::orderBy('name')->pluck('name'),
            'pantryBasics' => RecipeMatcher::PANTRY_BASICS,
        ]);
    }
}
