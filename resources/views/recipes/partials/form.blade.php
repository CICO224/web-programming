{{--
    Shared form for creating and editing a recipe, laid out as grouped inset
    sections (iOS Settings style): Basics, Photo, Timing & servings,
    Ingredients, Steps. Ingredient and step rows are handled by Alpine
    ("recipeForm" in resources/js/app.js).
--}}
@php
    $oldIngredients = old('ingredients', $initialIngredients);
    $oldSteps = old('steps', $initialSteps);
    // Small round icon buttons for the row controls (move up / down, remove).
    $rowButton = 'icon-btn text-ink-secondary hover:bg-black/5 hover:text-ink disabled:pointer-events-none disabled:opacity-30 dark:text-ink-dark-secondary dark:hover:bg-white/10 dark:hover:text-ink-dark';
    $removeButton = 'icon-btn text-ink-secondary hover:bg-red-500/10 hover:text-red-600 dark:text-ink-dark-secondary dark:hover:bg-red-500/15 dark:hover:text-red-400';
    $rowDivider = 'border-t border-hairline first-of-type:border-t-0 dark:border-hairline-dark';
    $addRow = 'focus-ring flex min-h-[52px] w-full items-center gap-3 border-t border-hairline px-4 text-callout font-semibold text-ink transition duration-250 ease-apple hover:bg-black/[.03] dark:border-hairline-dark dark:text-ink-dark dark:hover:bg-white/[.04]';
    $addIcon = 'flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ink text-white dark:bg-ink-dark dark:text-ink';
    $hint = 'mt-2 px-1 text-footnote text-ink-secondary dark:text-ink-dark-secondary';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data"
      x-data="recipeForm({ ingredients: @js(array_values($oldIngredients)), steps: @js(array_values($oldSteps)), errors: @js($errors->getMessages()) })">
    @csrf
    @if ($recipe->exists)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="card mb-8 flex items-start gap-3 p-4 text-callout text-red-600 dark:text-red-400" role="alert">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
            <p class="font-semibold">Please fix the {{ Str::plural('problem', $errors->count()) }} below.</p>
        </div>
    @endif

    <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start">
        {{-- 1. Basics --}}
        <section aria-labelledby="basics-heading" class="min-w-0 lg:col-start-1 lg:row-start-1">
            <h2 id="basics-heading" class="group-caption">Basics</h2>
            <div class="card space-y-5 p-4 sm:p-5">
                <div class="grid gap-5 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <x-input-label for="title" value="Recipe name" />
                        <x-text-input id="title" name="title" type="text" required maxlength="120"
                                      :value="old('title', $recipe->title)" placeholder="e.g. Nasi Goreng Kampung" />
                        <x-input-error :messages="$errors->get('title')" />
                    </div>

                    <div>
                        <x-input-label for="category_id" value="Category" />
                        <select id="category_id" name="category_id" required class="field cursor-pointer pe-10">
                            <option value="">Choose…</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $recipe->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" />
                    </div>
                </div>

                <div>
                    <x-input-label for="description" value="Short description" />
                    <textarea id="description" name="description" rows="3" required maxlength="1000" class="field"
                              placeholder="What makes this dish special?">{{ old('description', $recipe->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" />
                </div>

                <fieldset class="min-w-0">
                    <legend class="field-label">Difficulty</legend>
                    <div class="segmented flex w-full">
                        @foreach ($difficulties as $difficulty)
                            <label class="relative flex-1">
                                <input type="radio" name="difficulty" value="{{ $difficulty->value }}" class="peer sr-only"
                                       @checked(old('difficulty', $recipe->difficulty?->value) === $difficulty->value)>
                                <span class="segment min-h-[40px] w-full justify-center peer-checked:bg-surface-card peer-checked:text-ink peer-checked:shadow-card peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500 dark:peer-checked:bg-surface-raised-dark dark:peer-checked:text-ink-dark">
                                    {{ $difficulty->label() }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('difficulty')" />
                </fieldset>
            </div>
        </section>

        {{-- Side column on desktop (photo + timing); stacked in order on phones. --}}
        <div class="min-w-0 space-y-8 lg:sticky lg:top-24 lg:col-start-2 lg:row-span-3 lg:row-start-1">
            {{-- 2. Photo --}}
            <section aria-labelledby="photo-heading" x-data="{ preview: null, fileName: '', remove: false }">
                <h2 id="photo-heading" class="group-caption">Photo</h2>
                <div class="group-inset">
                    <div class="relative aspect-[4/3] w-full overflow-hidden">
                        <template x-if="preview">
                            <img :src="preview" alt="New photo preview" class="h-full w-full object-cover">
                        </template>
                        <template x-if="!preview">
                            @if ($recipe->image_url)
                                <x-recipe-image :recipe="$recipe" class="h-full w-full transition-opacity duration-250 ease-apple" x-bind:class="remove && 'opacity-30'" />
                            @else
                                <div class="flex h-full w-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-neutral-100 via-neutral-200 to-neutral-300 text-neutral-500 dark:from-neutral-800 dark:via-neutral-900 dark:to-black dark:text-neutral-400">
                                    <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.16-5.16a2.25 2.25 0 0 1 3.18 0l5.16 5.16m-1.5-1.5 1.41-1.41a2.25 2.25 0 0 1 3.18 0l2.91 2.91M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Zm10.5-11.25h.008v.008h-.008V9.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/></svg>
                                    <span class="text-footnote font-medium">No photo yet</span>
                                </div>
                            @endif
                        </template>
                        <span x-show="preview" x-cloak class="badge-ink absolute start-3 top-3">New photo</span>
                        <span x-show="remove && !preview" x-cloak class="badge-ink absolute start-3 top-3">Will be removed</span>
                    </div>

                    <div class="group-row flex-wrap">
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" x-ref="photo" class="peer sr-only"
                               @change="if (preview) URL.revokeObjectURL(preview); const file = $event.target.files[0]; preview = file ? URL.createObjectURL(file) : null; fileName = file ? file.name : ''">
                        <label for="image"
                               class="btn-ghost cursor-pointer peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500 peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-surface-card dark:peer-focus-visible:ring-offset-surface-card-dark">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.83 6.18a2.31 2.31 0 0 1-1.64 1.06c-.38.05-.76.11-1.13.18C3 7.6 2.25 8.5 2.25 9.57V18A2.25 2.25 0 0 0 4.5 20.25h15A2.25 2.25 0 0 0 21.75 18V9.57c0-1.07-.75-1.97-1.81-2.15a47 47 0 0 0-1.13-.18 2.31 2.31 0 0 1-1.64-1.06l-.82-1.31a2.19 2.19 0 0 0-1.74-1.04 48.8 48.8 0 0 0-5.22 0 2.19 2.19 0 0 0-1.74 1.04l-.82 1.31ZM16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Zm2.25-2.25h.008v.008h-.008V10.5Z"/></svg>
                            {{ $recipe->image_url ? 'Replace photo' : 'Choose photo' }}
                        </label>
                        <span class="min-w-0 flex-1 truncate text-footnote text-ink-secondary dark:text-ink-dark-secondary" x-text="fileName"></span>
                        <button type="button" x-show="preview" x-cloak class="{{ $removeButton }}" aria-label="Clear the new photo"
                                @click="URL.revokeObjectURL(preview); preview = null; fileName = ''; $refs.photo.value = ''">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        </button>
                    </div>

                    @if ($recipe->image)
                        <label class="group-row cursor-pointer text-callout text-ink dark:text-ink-dark">
                            <input type="checkbox" name="remove_image" value="1" x-model="remove" class="check">
                            Remove the current photo
                        </label>
                    @endif
                </div>
                <p class="{{ $hint }}">JPG, PNG or WebP, up to 2 MB. A landscape photo looks best.</p>
                <x-input-error :messages="$errors->get('image')" class="px-1" />
            </section>

            {{-- 3. Timing & servings --}}
            <section aria-labelledby="timing-heading">
                <h2 id="timing-heading" class="group-caption">Timing &amp; servings</h2>
                <div class="group-inset">
                    @foreach ([
                        ['id' => 'prep_time', 'label' => 'Prep time', 'sr' => '(minutes)', 'suffix' => 'min', 'min' => 0, 'max' => 1440],
                        ['id' => 'cook_time', 'label' => 'Cook time', 'sr' => '(minutes)', 'suffix' => 'min', 'min' => 0, 'max' => 1440],
                        ['id' => 'servings', 'label' => 'Servings', 'sr' => '', 'suffix' => '', 'min' => 1, 'max' => 50],
                    ] as $row)
                        <div class="group-row flex-wrap">
                            <label for="{{ $row['id'] }}" class="flex-1 text-body text-ink dark:text-ink-dark">
                                {{ $row['label'] }}@if ($row['sr'])<span class="sr-only"> {{ $row['sr'] }}</span>@endif
                            </label>
                            <div class="flex items-center gap-2">
                                <x-text-input id="{{ $row['id'] }}" name="{{ $row['id'] }}" type="number" min="{{ $row['min'] }}" max="{{ $row['max'] }}"
                                              inputmode="numeric" required class="w-24 text-right"
                                              :value="old($row['id'], $recipe->{$row['id']})" />
                                <span class="w-8 text-callout text-ink-secondary dark:text-ink-dark-secondary" aria-hidden="true">{{ $row['suffix'] }}</span>
                            </div>
                            <x-input-error :messages="$errors->get($row['id'])" class="mt-0 basis-full" />
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- 4. Ingredients --}}
        <section aria-labelledby="ingredients-heading" class="min-w-0 lg:col-start-1 lg:row-start-2">
            <h2 id="ingredients-heading" class="group-caption">Ingredients</h2>
            <x-input-error :messages="$errors->get('ingredients')" class="mb-2 px-1" />

            {{-- Suggestions from the shared ingredient list, so names stay consistent. --}}
            <datalist id="ingredient-names">{{-- filled as you type from ingredients.suggest (resources/js/app.js) --}}</datalist>

            <div class="card overflow-hidden">
                <div class="hidden items-center gap-3 border-b border-hairline px-4 py-2.5 text-footnote font-semibold uppercase tracking-[.08em] text-ink-tertiary dark:border-hairline-dark dark:text-ink-dark-tertiary md:flex" aria-hidden="true">
                    <span class="w-6 shrink-0"></span>
                    <div class="grid flex-1 grid-cols-[minmax(0,1.5fr)_4.5rem_11.5rem_minmax(0,1fr)] gap-2">
                        <span>Ingredient</span>
                        <span>Amount</span>
                        <span>Unit</span>
                        <span>Note (optional)</span>
                    </div>
                    <span class="w-[8.5rem] shrink-0"></span>
                </div>

                <ol x-ref="ingredientList">
                    <template x-for="(row, index) in ingredients" :key="row.key">
                        <li class="px-4 py-3 transition-colors duration-250 ease-apple {{ $rowDivider }}"
                            :class="dragging === row.key ? 'bg-black/[.04] dark:bg-white/[.06]' : ''">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-2 md:flex-nowrap">
                                <button type="button" tabindex="-1" aria-hidden="true" title="Drag to reorder"
                                        class="focus-ring -ms-1 hidden h-11 w-6 shrink-0 cursor-grab touch-none items-center justify-center rounded-control text-ink-tertiary hover:text-ink active:cursor-grabbing dark:text-ink-dark-tertiary dark:hover:text-ink-dark sm:flex"
                                        @pointerdown="startDrag('ingredients', index, $event)">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M7 4a1.25 1.25 0 1 1-2.5 0A1.25 1.25 0 0 1 7 4Zm0 6a1.25 1.25 0 1 1-2.5 0A1.25 1.25 0 0 1 7 10Zm-1.25 7.25a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5ZM15.5 4A1.25 1.25 0 1 1 13 4a1.25 1.25 0 0 1 2.5 0Zm-1.25 7.25a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5ZM15.5 16a1.25 1.25 0 1 1-2.5 0 1.25 1.25 0 0 1 2.5 0Z"/></svg>
                                </button>
                                <div class="grid min-w-0 basis-full grid-cols-[5rem_minmax(0,1fr)] gap-2 md:flex-1 md:basis-0 md:grid-cols-[minmax(0,1.5fr)_4.5rem_11.5rem_minmax(0,1fr)]">
                                    <div class="col-span-2 md:col-span-1">
                                        <label class="sr-only" :for="'ing-name-' + index" x-text="'Ingredient ' + (index + 1)"></label>
                                        <input type="text" :id="'ing-name-' + index" :name="`ingredients[${index}][name]`" x-model="row.name"
                                               list="ingredient-names" data-suggest="{{ route('ingredients.suggest') }}" required maxlength="80" placeholder="e.g. Garlic" class="field">
                                    </div>
                                    <div>
                                        <label class="sr-only" :for="'ing-qty-' + index">Amount</label>
                                        <input type="number" :id="'ing-qty-' + index" :name="`ingredients[${index}][quantity]`" x-model="row.quantity"
                                               step="any" min="0" inputmode="decimal" placeholder="3" class="field">
                                    </div>
                                    <div class="min-w-0">
                                        <label class="sr-only" :for="'ing-unit-' + index">Unit</label>
                                        <select :id="'ing-unit-' + index" :name="`ingredients[${index}][unit]`" x-model="row.unit"
                                                class="field cursor-pointer truncate pe-8">
                                            <option value="">(none)</option>
                                            @foreach ($units as $unit)
                                                <option value="{{ $unit->value }}">{{ $unit->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-span-2 md:col-span-1">
                                        <label class="sr-only" :for="'ing-note-' + index">Note</label>
                                        <input type="text" :id="'ing-note-' + index" :name="`ingredients[${index}][note]`" x-model="row.note"
                                               maxlength="100" placeholder="minced" class="field">
                                    </div>
                                </div>

                                <span class="flex-1 text-footnote font-semibold text-ink-tertiary dark:text-ink-dark-tertiary md:hidden"
                                      x-text="'Ingredient ' + (index + 1)" aria-hidden="true"></span>
                                <div class="flex shrink-0 items-center justify-end gap-1 md:w-[8.5rem]">
                                    <button type="button" class="{{ $rowButton }}" :disabled="index === 0"
                                            @click="moveIngredient(index, -1)"
                                            :aria-label="'Move ingredient ' + (index + 1) + ' up'">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M14.77 12.79a.75.75 0 0 1-1.06-.02L10 8.83l-3.71 3.94a.75.75 0 1 1-1.08-1.04l4.25-4.5a.75.75 0 0 1 1.08 0l4.25 4.5a.75.75 0 0 1-.02 1.06Z" clip-rule="evenodd"/></svg>
                                    </button>
                                    <button type="button" class="{{ $rowButton }}" :disabled="index === ingredients.length - 1"
                                            @click="moveIngredient(index, 1)"
                                            :aria-label="'Move ingredient ' + (index + 1) + ' down'">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                                    </button>
                                    <button type="button" class="{{ $removeButton }}" @click="removeIngredient(index)" x-show="ingredients.length > 1"
                                            :aria-label="'Remove ingredient ' + (index + 1)">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.44c-.8.08-1.57.18-2.34.3a.75.75 0 1 0 .23 1.49l.15-.02.84 10.52A2.75 2.75 0 0 0 7.62 19h4.76a2.75 2.75 0 0 0 2.74-2.52l.84-10.52.15.02a.75.75 0 0 0 .23-1.49A41 41 0 0 0 14 4.19v-.44A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.67.03 2.5.08v-.33c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.33C8.33 4.03 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd"/></svg>
                                    </button>
                                </div>
                            </div>
                            <template x-for="field in ['name', 'quantity', 'unit', 'note']">
                                <p class="field-error" x-show="error(`ingredients.${index}.${field}`)"
                                   x-text="error(`ingredients.${index}.${field}`)"></p>
                            </template>
                        </li>
                    </template>
                </ol>

                <button type="button" @click="addIngredient()" class="{{ $addRow }}">
                    <span class="{{ $addIcon }}" aria-hidden="true">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
                    </span>
                    Add ingredient
                </button>
            </div>
            <p class="{{ $hint }}">Leave the amount empty for things like "salt, to taste".</p>
        </section>

        {{-- 5. Steps --}}
        <section aria-labelledby="steps-heading" class="min-w-0 lg:col-start-1 lg:row-start-3">
            <h2 id="steps-heading" class="group-caption">Steps</h2>
            <x-input-error :messages="$errors->get('steps')" class="mb-2 px-1" />

            <div class="card overflow-hidden">
                <ol x-ref="stepList">
                    <template x-for="(step, index) in steps" :key="step.key">
                        <li class="px-4 py-3 transition-colors duration-250 ease-apple {{ $rowDivider }}"
                            :class="dragging === step.key ? 'bg-black/[.04] dark:bg-white/[.06]' : ''">
                            <div class="flex flex-wrap items-start gap-x-3 gap-y-2 md:flex-nowrap">
                                <button type="button" tabindex="-1" aria-hidden="true" title="Drag to reorder"
                                        class="focus-ring -ms-1 mt-1 hidden h-11 w-6 shrink-0 cursor-grab touch-none items-center justify-center rounded-control text-ink-tertiary hover:text-ink active:cursor-grabbing dark:text-ink-dark-tertiary dark:hover:text-ink-dark sm:flex"
                                        @pointerdown="startDrag('steps', index, $event)">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M7 4a1.25 1.25 0 1 1-2.5 0A1.25 1.25 0 0 1 7 4Zm0 6a1.25 1.25 0 1 1-2.5 0A1.25 1.25 0 0 1 7 10Zm-1.25 7.25a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5ZM15.5 4A1.25 1.25 0 1 1 13 4a1.25 1.25 0 0 1 2.5 0Zm-1.25 7.25a1.25 1.25 0 1 0 0-2.5 1.25 1.25 0 0 0 0 2.5ZM15.5 16a1.25 1.25 0 1 1-2.5 0 1.25 1.25 0 0 1 2.5 0Z"/></svg>
                                </button>
                                <span class="mt-2.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ink text-footnote font-semibold text-white dark:bg-ink-dark dark:text-ink"
                                      x-text="index + 1" aria-hidden="true"></span>
                                <div class="min-w-0 flex-1 basis-[calc(100%-2.5rem)] md:basis-0">
                                    <label class="sr-only" :for="'step-' + index" x-text="'Step ' + (index + 1)"></label>
                                    <textarea :id="'step-' + index" :name="`steps[${index}]`" x-model="step.text" rows="2" required maxlength="1000"
                                              placeholder="Describe this step…" class="field"></textarea>
                                    <p class="field-error" x-show="error(`steps.${index}`)" x-text="error(`steps.${index}`)"></p>
                                </div>
                                <div class="ms-auto flex shrink-0 items-center gap-1 md:ms-0 md:mt-0.5">
                                    <button type="button" class="{{ $rowButton }}" @click="moveStep(index, -1)" :disabled="index === 0"
                                            :aria-label="'Move step ' + (index + 1) + ' up'">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M14.77 12.79a.75.75 0 0 1-1.06-.02L10 8.83l-3.71 3.94a.75.75 0 1 1-1.08-1.04l4.25-4.5a.75.75 0 0 1 1.08 0l4.25 4.5a.75.75 0 0 1-.02 1.06Z" clip-rule="evenodd"/></svg>
                                    </button>
                                    <button type="button" class="{{ $rowButton }}" @click="moveStep(index, 1)" :disabled="index === steps.length - 1"
                                            :aria-label="'Move step ' + (index + 1) + ' down'">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                                    </button>
                                    <button type="button" class="{{ $removeButton }}" @click="removeStep(index)" x-show="steps.length > 1"
                                            :aria-label="'Remove step ' + (index + 1)">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.44c-.8.08-1.57.18-2.34.3a.75.75 0 1 0 .23 1.49l.15-.02.84 10.52A2.75 2.75 0 0 0 7.62 19h4.76a2.75 2.75 0 0 0 2.74-2.52l.84-10.52.15.02a.75.75 0 0 0 .23-1.49A41 41 0 0 0 14 4.19v-.44A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.67.03 2.5.08v-.33c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.33C8.33 4.03 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd"/></svg>
                                    </button>
                                </div>
                            </div>
                        </li>
                    </template>
                </ol>

                <button type="button" @click="addStep()" class="{{ $addRow }}">
                    <span class="{{ $addIcon }}" aria-hidden="true">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
                    </span>
                    Add step
                </button>
            </div>
            <p class="{{ $hint }}">One action per step works best.</p>
        </section>
    </div>

    {{-- Action bar: floats above the tab bar on phones, sits under the form on desktop. --}}
    <div class="glass sticky bottom-[calc(4.5rem+max(.75rem,env(safe-area-inset-bottom)))] z-20 mt-8 flex items-center gap-2 rounded-full p-1.5 shadow-float sm:justify-end lg:bottom-6">
        <a href="{{ $recipe->exists ? route('recipes.show', $recipe) : route('recipes.mine') }}"
           class="btn-ghost flex-1 sm:flex-none">Cancel</a>
        <button type="submit" class="btn-primary flex-1 sm:flex-none">
            {{ $recipe->exists ? 'Save changes' : 'Publish recipe' }}
        </button>
    </div>
</form>
