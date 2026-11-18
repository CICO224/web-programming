<button {{ $attributes->merge(['type' => 'submit', 'class' => 'focus-ring inline-flex items-center rounded-full bg-brand-600 px-4 py-2 text-callout font-semibold text-white shadow-card transition duration-250 ease-apple hover:bg-brand-700 active:scale-97 disabled:opacity-40']) }}>
    {{ $slot }}
</button>
