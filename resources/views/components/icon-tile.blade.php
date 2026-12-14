{{-- Tinted rounded square with a centred icon. Size via class, e.g. class="h-16 w-16" (add icon="h-8 w-8" for a bigger glyph). --}}
@props(['name', 'icon' => 'h-5 w-5', 'solid' => false])

<span {{ $attributes->merge(['class' => 'inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] bg-brand-50 text-brand-700 dark:bg-brand-900 dark:text-brand-400']) }} aria-hidden="true">
    <x-icon :name="$name" :solid="$solid" :class="$icon" />
</span>
