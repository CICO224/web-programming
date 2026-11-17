{{-- Search box used at the top of admin lists. Extra filters can go in the slot. --}}
@props(['value' => '', 'placeholder' => 'Search…'])

<form method="GET" class="flex flex-wrap items-center gap-2" role="search">
    <label class="sr-only" for="admin-search">Search</label>
    <input id="admin-search" type="search" name="q" value="{{ $value }}" placeholder="{{ $placeholder }}"
           class="w-64 max-w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
    {{ $slot }}
    <button type="submit" class="rounded-md bg-gray-800 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700">Search</button>
    @if (request()->query())
        <a href="{{ url()->current() }}" class="text-sm text-gray-600 hover:text-gray-900">Clear</a>
    @endif
</form>
