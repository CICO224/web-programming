{{-- A recipe's photo, or a soft placeholder when it has none. --}}
@props(['recipe'])

@if ($recipe->image_url)
    <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" loading="lazy"
         {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'flex items-center justify-center bg-gradient-to-br from-brand-100 to-amber-50 text-brand-400']) }}
         role="img" aria-label="{{ $recipe->title }} (no photo)">
        <svg class="h-1/3 max-h-16 w-auto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h18M4 13a8 8 0 0 0 16 0M12 5v2M9 6l.5 1.5M15 6l-.5 1.5"/>
        </svg>
    </div>
@endif
