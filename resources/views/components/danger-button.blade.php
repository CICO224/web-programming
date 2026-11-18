<button {{ $attributes->merge(['type' => 'submit', 'class' => 'focus-ring inline-flex items-center rounded-full bg-red-600 px-4 py-2 text-callout font-semibold text-white transition duration-250 ease-apple hover:bg-red-500 active:scale-97 disabled:opacity-40']) }}>
    {{ $slot }}
</button>
