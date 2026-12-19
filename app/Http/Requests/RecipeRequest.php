<?php

namespace App\Http\Requests;

use App\Enums\Difficulty;
use App\Enums\Unit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validation for both the "new recipe" and "edit recipe" forms. */
class RecipeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // permission is checked by RecipePolicy on the route
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:1000'],
            'prep_time' => ['required', 'integer', 'min:0', 'max:1440'],
            'cook_time' => ['required', 'integer', 'min:0', 'max:1440'],
            'servings' => ['required', 'integer', 'min:1', 'max:50'],
            'difficulty' => ['required', Rule::enum(Difficulty::class)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],

            'ingredients' => ['required', 'array', 'min:1', 'max:50'],
            'ingredients.*.name' => ['required', 'string', 'max:80'],
            'ingredients.*.quantity' => ['nullable', 'numeric', 'min:0.01', 'max:99999'],
            'ingredients.*.unit' => ['nullable', Rule::enum(Unit::class)],
            'ingredients.*.note' => ['nullable', 'string', 'max:100'],

            'steps' => ['required', 'array', 'min:1', 'max:30'],
            'steps.*' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'ingredients.required' => __('Add at least one ingredient.'),
            'ingredients.*.name.required' => __('Ingredient :position needs a name.'),
            'ingredients.*.quantity.numeric' => __('The amount of ingredient :position must be a number.'),
            'ingredients.*.quantity.min' => __('The amount of ingredient :position must be more than 0.'),
            'steps.required' => __('Add at least one step.'),
            'steps.*.required' => __('Step :position cannot be empty.'),
            'image.max' => __('The photo must be 2 MB or smaller.'),
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => __('category'),
            'prep_time' => __('prep time'),
            'cook_time' => __('cook time'),
        ];
    }
}
