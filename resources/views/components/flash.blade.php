{{--
    Banner after an action:
      ->with('success', 'Recipe updated.')   green
      ->with('error', 'You can't do that.')  red
--}}
@foreach (['success' => 'border-green-200 bg-green-50 text-green-800', 'error' => 'border-red-200 bg-red-50 text-red-800'] as $type => $classes)
    @if (session($type))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, {{ $type === 'error' ? 8000 : 5000 }})" x-transition
             class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 print:hidden" role="{{ $type === 'error' ? 'alert' : 'status' }}">
            <div class="flex items-center justify-between gap-4 rounded-lg border px-4 py-3 text-sm {{ $classes }}">
                <span>{{ session($type) }}</span>
                <button type="button" @click="show = false" class="opacity-70 hover:opacity-100" aria-label="Close">&times;</button>
            </div>
        </div>
    @endif
@endforeach
