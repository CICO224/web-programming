{{--
    Heart button to save a recipe.
      <x-favorite-button :recipe="$recipe" :favorited="$recipe->is_favorited" />            round icon (for cards)
      <x-favorite-button :recipe="$recipe" :favorited="..." :count="..." variant="full" />  button with text
    Guests see the same heart, but it takes them to the login page.
--}}
@props(['recipe', 'favorited' => false, 'count' => null, 'variant' => 'icon'])

@php
    $iconClasses = 'flex h-9 w-9 items-center justify-center rounded-full bg-white/90 shadow-sm backdrop-blur transition hover:scale-110';
    $fullClasses = 'inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50';
    $heart = 'M10 17.5s-6.5-3.9-6.5-8.6A3.6 3.6 0 0 1 10 6.4a3.6 3.6 0 0 1 6.5 2.5c0 4.7-6.5 8.6-6.5 8.6Z';
@endphp

@auth
    <form method="POST" action="{{ $favorited ? route('favorites.destroy', $recipe) : route('favorites.store', $recipe) }}"
          x-data="favoriteButton({ favorited: @js((bool) $favorited), count: @js($count), url: @js(route('favorites.store', $recipe)) })"
          @submit.prevent="toggle()" {{ $attributes }}>
        @csrf
        @if ($favorited)
            @method('DELETE')
        @endif

        <button type="submit" class="{{ $variant === 'full' ? $fullClasses : $iconClasses }}"
                :aria-pressed="favorited.toString()"
                :aria-label="favorited ? 'Remove from favorites' : 'Save to favorites'"
                aria-label="{{ $favorited ? 'Remove from favorites' : 'Save to favorites' }}">
            <svg class="h-5 w-5" viewBox="0 0 20 20" stroke-width="1.6"
                 :class="favorited ? 'fill-red-500 stroke-red-500' : 'fill-none stroke-gray-600'"
                 @class(['fill-red-500 stroke-red-500' => $favorited, 'fill-none stroke-gray-600' => ! $favorited])
                 aria-hidden="true">
                <path stroke-linejoin="round" d="{{ $heart }}"/>
            </svg>
            @if ($variant === 'full')
                <span x-text="favorited ? 'Saved' : 'Save'">{{ $favorited ? 'Saved' : 'Save' }}</span>
                @if ($count !== null)
                    <span class="rounded-full bg-gray-100 px-2 text-xs text-gray-600" x-text="count">{{ $count }}</span>
                @endif
            @endif
        </button>
    </form>
@else
    <a href="{{ route('login') }}" class="{{ $variant === 'full' ? $fullClasses : $iconClasses }}"
       aria-label="Log in to save this recipe" {{ $attributes }}>
        <svg class="h-5 w-5 fill-none stroke-gray-600" viewBox="0 0 20 20" stroke-width="1.6" aria-hidden="true">
            <path stroke-linejoin="round" d="{{ $heart }}"/>
        </svg>
        @if ($variant === 'full')
            <span>Save</span>
            @if ($count !== null)
                <span class="rounded-full bg-gray-100 px-2 text-xs text-gray-600">{{ $count }}</span>
            @endif
        @endif
    </a>
@endauth
