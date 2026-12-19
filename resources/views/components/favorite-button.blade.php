{{--
    Heart button to save a recipe.
      <x-favorite-button :recipe="$recipe" :favorited="$recipe->is_favorited" />            round icon (for cards)
      <x-favorite-button :recipe="$recipe" :favorited="..." :count="..." variant="full" />  button with text
    Guests see the same heart, but it takes them to the login page.
--}}
@props(['recipe', 'favorited' => false, 'count' => null, 'variant' => 'icon'])

@php
    $iconClasses = 'focus-ring flex h-11 w-11 items-center justify-center rounded-full bg-white ring-1 ring-hairline transition duration-150 active:scale-[.98] dark:bg-surface-raised-dark dark:ring-hairline-dark';
    $fullClasses = 'btn-ghost';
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
                @if ($variant !== 'full')
                    :aria-label="favorited ? @js(__('Remove from favorites')) : @js(__('Save to favorites'))"
                    aria-label="{{ $favorited ? __('Remove from favorites') : __('Save to favorites') }}"
                @endif>
            <svg class="h-5 w-5" viewBox="0 0 20 20" stroke-width="1.6"
                 :class="favorited ? 'fill-brand-600 stroke-brand-600 dark:fill-brand-400 dark:stroke-brand-400' : 'fill-none stroke-ink dark:stroke-ink-dark'"
                 @class(['fill-brand-600 stroke-brand-600 dark:fill-brand-400 dark:stroke-brand-400' => $favorited, 'fill-none stroke-ink dark:stroke-ink-dark' => ! $favorited])
                 aria-hidden="true">
                <path stroke-linejoin="round" d="{{ $heart }}"/>
            </svg>
            @if ($variant === 'full')
                <span x-text="favorited ? @js(__('Saved')) : @js(__('Save'))">{{ $favorited ? __('Saved') : __('Save') }}</span>
                @if ($count !== null)
                    <span class="chip-count" x-text="count" aria-hidden="true">{{ $count }}</span>
                    <span class="sr-only">, {{ __('saved by') }} <span x-text="count">{{ $count }}</span></span>
                @endif
            @endif
        </button>
    </form>
@else
    <a href="{{ route('login') }}" aria-label="{{ __('Log in to save this recipe') }}"
       {{ $attributes->merge(['class' => $variant === 'full' ? $fullClasses : $iconClasses]) }}>
        <svg class="h-5 w-5 fill-none stroke-ink dark:stroke-ink-dark" viewBox="0 0 20 20" stroke-width="1.6" aria-hidden="true">
            <path stroke-linejoin="round" d="{{ $heart }}"/>
        </svg>
        @if ($variant === 'full')
            <span>{{ __('Save') }}</span>
            @if ($count !== null)
                <span class="chip-count" aria-hidden="true">{{ $count }}</span>
                <span class="sr-only">, {{ __('saved by') }} {{ $count }}</span>
            @endif
        @endif
    </a>
@endauth
