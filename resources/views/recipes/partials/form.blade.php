{{--
    Shared form for creating and editing a recipe.
    Ingredient and step rows are handled by Alpine ("recipeForm" in resources/js/app.js).
--}}
@php
    $oldIngredients = old('ingredients', $initialIngredients);
    $oldSteps = old('steps', $initialSteps);
    $fieldClass = 'mt-1 block w-full border-gray-300 focus:border-brand-500 focus:ring-brand-500 rounded-md shadow-sm';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-8"
      x-data="recipeForm({ ingredients: @js(array_values($oldIngredients)), steps: @js(array_values($oldSteps)), errors: @js($errors->getMessages()) })">
    @csrf
    @if ($recipe->exists)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
            <p class="font-semibold">Please fix the {{ Str::plural('problem', $errors->count()) }} below.</p>
        </div>
    @endif

    {{-- 1. Basic details --}}
    <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Basic details</h3>

        <div class="mt-6 grid gap-6 sm:grid-cols-6">
            <div class="sm:col-span-4">
                <x-input-label for="title" value="Recipe name" />
                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required maxlength="120"
                              :value="old('title', $recipe->title)" placeholder="e.g. Nasi Goreng Kampung" />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="category_id" value="Category" />
                <select id="category_id" name="category_id" required class="{{ $fieldClass }}">
                    <option value="">Choose…</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $recipe->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
            </div>

            <div class="sm:col-span-6">
                <x-input-label for="description" value="Short description" />
                <textarea id="description" name="description" rows="3" required maxlength="1000" class="{{ $fieldClass }}"
                          placeholder="What makes this dish special?">{{ old('description', $recipe->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="sm:col-span-3 lg:col-span-1">
                <x-input-label for="prep_time" value="Prep time (min)" />
                <x-text-input id="prep_time" name="prep_time" type="number" min="0" max="1440" class="mt-1 block w-full" required
                              :value="old('prep_time', $recipe->prep_time)" />
                <x-input-error :messages="$errors->get('prep_time')" class="mt-2" />
            </div>

            <div class="sm:col-span-3 lg:col-span-1">
                <x-input-label for="cook_time" value="Cook time (min)" />
                <x-text-input id="cook_time" name="cook_time" type="number" min="0" max="1440" class="mt-1 block w-full" required
                              :value="old('cook_time', $recipe->cook_time)" />
                <x-input-error :messages="$errors->get('cook_time')" class="mt-2" />
            </div>

            <div class="sm:col-span-3 lg:col-span-2">
                <x-input-label for="servings" value="Servings" />
                <x-text-input id="servings" name="servings" type="number" min="1" max="50" class="mt-1 block w-full" required
                              :value="old('servings', $recipe->servings)" />
                <x-input-error :messages="$errors->get('servings')" class="mt-2" />
            </div>

            <fieldset class="sm:col-span-3 lg:col-span-2">
                <legend class="block text-sm font-medium text-gray-700">Difficulty</legend>
                <div class="mt-2 flex gap-2">
                    @foreach ($difficulties as $difficulty)
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="difficulty" value="{{ $difficulty->value }}" class="peer sr-only"
                                   @checked(old('difficulty', $recipe->difficulty?->value) === $difficulty->value)>
                            <span class="block rounded-md border border-gray-300 px-3 py-2 text-center text-sm text-gray-700 peer-checked:border-brand-600 peer-checked:bg-brand-50 peer-checked:font-semibold peer-checked:text-brand-700 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500">
                                {{ $difficulty->label() }}
                            </span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('difficulty')" class="mt-2" />
            </fieldset>
        </div>
    </section>

    {{-- 2. Photo --}}
    <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200"
             x-data="{ preview: null, remove: false }">
        <h3 class="text-lg font-semibold text-gray-900">Photo</h3>
        <p class="mt-1 text-sm text-gray-500">JPG, PNG or WebP, up to 2 MB. A landscape photo looks best.</p>

        <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center">
            <div class="aspect-[4/3] w-full overflow-hidden rounded-lg sm:w-56">
                <template x-if="preview">
                    <img :src="preview" alt="New photo preview" class="h-full w-full object-cover">
                </template>
                <template x-if="!preview">
                    <x-recipe-image :recipe="$recipe" class="h-full w-full" x-bind:class="remove && 'opacity-30'" />
                </template>
            </div>

            <div class="space-y-3">
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                       class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                @if ($recipe->image)
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remove_image" value="1" x-model="remove"
                               class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
                        Remove the current photo
                    </label>
                @endif
                <x-input-error :messages="$errors->get('image')" />
            </div>
        </div>
    </section>

    {{-- 3. Ingredients --}}
    <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Ingredients</h3>
                <p class="mt-1 text-sm text-gray-500">Leave the amount empty for things like "salt, to taste".</p>
            </div>
        </div>
        <x-input-error :messages="$errors->get('ingredients')" class="mt-2" />

        {{-- Suggestions from the shared ingredient list, so names stay consistent. --}}
        <datalist id="ingredient-names">
            @foreach ($ingredientNames as $name)
                <option value="{{ $name }}"></option>
            @endforeach
        </datalist>

        <div class="mt-4 hidden grid-cols-12 gap-2 px-1 text-xs font-medium uppercase tracking-wide text-gray-500 md:grid">
            <span class="col-span-4">Ingredient</span>
            <span class="col-span-2">Amount</span>
            <span class="col-span-2">Unit</span>
            <span class="col-span-3">Note (optional)</span>
        </div>

        <ol class="mt-2 space-y-3" x-ref="ingredientList">
            <template x-for="(row, index) in ingredients" :key="row.key">
                <li class="rounded-lg border border-gray-200 p-3 md:border-0 md:p-0">
                    <div class="grid grid-cols-12 gap-2">
                        <div class="col-span-12 md:col-span-4">
                            <label class="sr-only" :for="'ing-name-' + index" x-text="'Ingredient ' + (index + 1)"></label>
                            <input type="text" :id="'ing-name-' + index" :name="`ingredients[${index}][name]`" x-model="row.name"
                                   list="ingredient-names" required maxlength="80" placeholder="e.g. Garlic"
                                   class="block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        </div>
                        <div class="col-span-4 md:col-span-2">
                            <label class="sr-only" :for="'ing-qty-' + index">Amount</label>
                            <input type="number" :id="'ing-qty-' + index" :name="`ingredients[${index}][quantity]`" x-model="row.quantity"
                                   step="any" min="0" placeholder="3"
                                   class="block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        </div>
                        <div class="col-span-4 md:col-span-2">
                            <label class="sr-only" :for="'ing-unit-' + index">Unit</label>
                            <select :id="'ing-unit-' + index" :name="`ingredients[${index}][unit]`" x-model="row.unit"
                                    class="block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                                <option value="">(none)</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->value }}">{{ $unit->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-4 md:col-span-3">
                            <label class="sr-only" :for="'ing-note-' + index">Note</label>
                            <input type="text" :id="'ing-note-' + index" :name="`ingredients[${index}][note]`" x-model="row.note"
                                   maxlength="100" placeholder="minced"
                                   class="block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                        </div>
                        <div class="col-span-12 flex justify-end md:col-span-1 md:items-center md:justify-center">
                            <button type="button" @click="removeIngredient(index)" x-show="ingredients.length > 1"
                                    class="rounded-md p-2 text-gray-400 hover:bg-red-50 hover:text-red-600"
                                    :aria-label="'Remove ingredient ' + (index + 1)">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.44c-.8.08-1.57.18-2.34.3a.75.75 0 1 0 .23 1.49l.15-.02.84 10.52A2.75 2.75 0 0 0 7.62 19h4.76a2.75 2.75 0 0 0 2.74-2.52l.84-10.52.15.02a.75.75 0 0 0 .23-1.49A41 41 0 0 0 14 4.19v-.44A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.67.03 2.5.08v-.33c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.33C8.33 4.03 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd"/></svg>
                            </button>
                        </div>
                    </div>
                    <template x-for="field in ['name', 'quantity', 'unit', 'note']">
                        <p class="mt-1 text-sm text-red-600" x-show="error(`ingredients.${index}.${field}`)"
                           x-text="error(`ingredients.${index}.${field}`)"></p>
                    </template>
                </li>
            </template>
        </ol>

        <button type="button" @click="addIngredient()"
                class="mt-4 inline-flex items-center gap-1 rounded-md border border-dashed border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:border-brand-400 hover:text-brand-700">
            + Add ingredient
        </button>
    </section>

    {{-- 4. Steps --}}
    <section class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Steps</h3>
        <p class="mt-1 text-sm text-gray-500">One action per step works best.</p>
        <x-input-error :messages="$errors->get('steps')" class="mt-2" />

        <ol class="mt-4 space-y-4" x-ref="stepList">
            <template x-for="(step, index) in steps" :key="step.key">
                <li class="flex gap-3">
                    <span class="mt-2 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-semibold text-brand-700"
                          x-text="index + 1" aria-hidden="true"></span>
                    <div class="flex-1">
                        <label class="sr-only" :for="'step-' + index" x-text="'Step ' + (index + 1)"></label>
                        <textarea :id="'step-' + index" :name="`steps[${index}]`" x-model="step.text" rows="2" required maxlength="1000"
                                  placeholder="Describe this step…"
                                  class="block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500"></textarea>
                        <p class="mt-1 text-sm text-red-600" x-show="error(`steps.${index}`)" x-text="error(`steps.${index}`)"></p>
                    </div>
                    <div class="flex flex-col">
                        <button type="button" @click="moveStep(index, -1)" :disabled="index === 0"
                                class="rounded p-1 text-gray-400 hover:text-gray-700 disabled:opacity-30" :aria-label="'Move step ' + (index + 1) + ' up'">▲</button>
                        <button type="button" @click="moveStep(index, 1)" :disabled="index === steps.length - 1"
                                class="rounded p-1 text-gray-400 hover:text-gray-700 disabled:opacity-30" :aria-label="'Move step ' + (index + 1) + ' down'">▼</button>
                        <button type="button" @click="removeStep(index)" x-show="steps.length > 1"
                                class="rounded p-1 text-gray-400 hover:text-red-600" :aria-label="'Remove step ' + (index + 1)">✕</button>
                    </div>
                </li>
            </template>
        </ol>

        <button type="button" @click="addStep()"
                class="mt-4 inline-flex items-center gap-1 rounded-md border border-dashed border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:border-brand-400 hover:text-brand-700">
            + Add step
        </button>
    </section>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ $recipe->exists ? route('recipes.show', $recipe) : route('recipes.mine') }}"
           class="rounded-md px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Cancel</a>
        <button type="submit"
                class="rounded-md bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
            {{ $recipe->exists ? 'Save changes' : 'Publish recipe' }}
        </button>
    </div>
</form>
