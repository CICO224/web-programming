{{-- Search box used at the top of admin lists. Extra filters can go in the slot. --}}
@props(['value' => '', 'placeholder' => 'Search…'])

<form method="GET" class="flex min-w-0 flex-wrap items-center gap-2" role="search">
    <label class="sr-only" for="admin-search">Search</label>
    <input id="admin-search" type="search" name="q" value="{{ $value }}" placeholder="{{ $placeholder }}"
           class="field min-h-[44px] w-64 max-w-full">
    {{ $slot }}
    <button type="submit" class="btn-ink">Search</button>
    @if (request()->query())
        <a href="{{ url()->current() }}" class="btn-ghost">Clear</a>
    @endif
</form>
