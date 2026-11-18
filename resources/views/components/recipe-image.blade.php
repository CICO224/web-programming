{{-- A recipe's photo (pass loading="eager" for an above-the-fold hero), or a soft monochrome "plate" placeholder when it has none. --}}
@props(['recipe', 'loading' => 'lazy'])

@if ($recipe->image_url)
    <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" loading="{{ $loading }}"
         {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'flex items-center justify-center bg-gradient-to-br from-neutral-100 via-neutral-200 to-neutral-300 text-neutral-400 dark:from-neutral-800 dark:via-neutral-900 dark:to-black dark:text-neutral-600']) }}
         role="img" aria-label="{{ $recipe->title }} (no photo)">
        <svg class="h-1/3 max-h-16 w-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h18M4 13a8 8 0 0 0 16 0M12 5v2M9 6l.5 1.5M15 6l-.5 1.5"/>
        </svg>
    </div>
@endif
