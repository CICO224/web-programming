<x-app-layout>
    <x-slot name="title">{{ __('Edit :title', ['title' => $recipe->title]) }}</x-slot>

    <x-slot name="header">
        <h1 class="page-title">{{ __('Edit recipe') }}</h1>
        <p class="mt-1 truncate text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ $recipe->title }}</p>
    </x-slot>

    <div>
        <div class="mx-auto max-w-5xl space-y-8 px-4 pb-28 pt-6 sm:px-6 lg:pb-12">
            @include('recipes.partials.form', ['action' => route('recipes.update', $recipe)])

            <section aria-labelledby="delete-heading">
                <h2 id="delete-heading" class="section-title">{{ __('Danger zone') }}</h2>
                <div class="card flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <h3 class="text-headline text-red-600 dark:text-red-400">{{ __('Delete this recipe') }}</h3>
                        <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('It will also be removed from everyone\'s favorites and meal plans. This can\'t be undone.') }}</p>
                    </div>
                    <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" class="shrink-0"
                          @submit="if (!confirm(@js(__('Delete this recipe for good?')))) $event.preventDefault()">
                        @csrf
                        @method('DELETE')
                        <x-danger-button class="w-full sm:w-auto">{{ __('Delete recipe') }}</x-danger-button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
