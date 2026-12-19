{{-- Pill pagination: Previous / page numbers (segmented) / Next. Use with $paginator->links('partials.pagination'). --}}
@if ($paginator->hasPages())
    @php
        $start = max(1, $paginator->currentPage() - 2);
        $end = min($paginator->lastPage(), $paginator->currentPage() + 2);
    @endphp

    <nav role="navigation" aria-label="{{ __('Page navigation') }}" class="flex items-center justify-between gap-3">
        @if ($paginator->onFirstPage())
            <span class="btn-ghost pointer-events-none opacity-40" aria-disabled="true">{{ __('Previous') }}</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-ghost">{{ __('Previous') }}</a>
        @endif

        <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary sm:hidden">
            {{ __('Page :page of :total', ['page' => $paginator->currentPage(), 'total' => $paginator->lastPage()]) }}
        </p>

        <div class="segmented hidden sm:inline-flex">
            @foreach ($paginator->getUrlRange($start, $end) as $page => $url)
                @if ($page === $paginator->currentPage())
                    <span class="segment segment-active" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="segment" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">{{ $page }}</a>
                @endif
            @endforeach
        </div>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-ink">{{ __('Next') }}</a>
        @else
            <span class="btn-ink pointer-events-none opacity-40" aria-disabled="true">{{ __('Next') }}</span>
        @endif
    </nav>
@endif
