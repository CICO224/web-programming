{{-- A recipe's photo (pass loading="eager" for an above-the-fold hero), or a soft monochrome "plate" placeholder when it has none. --}}
@props(['recipe', 'loading' => 'lazy'])

@if ($recipe->image_url)
    <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" loading="{{ $loading }}"
         {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'flex items-center justify-center bg-brand-50 text-brand-600/60 dark:bg-brand-900 dark:text-brand-400/60']) }}
         role="img" aria-label="{{ $recipe->title }} (no photo)">
        <x-icon name="chef-hat" class="h-1/3 max-h-14 w-auto" />
    </div>
@endif
