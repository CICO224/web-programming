{{-- Green "saved" banner after an action, e.g. ->with('success', 'Recipe updated.') --}}
@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6" role="status">
        <div class="flex items-center justify-between gap-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            <span>{{ session('success') }}</span>
            <button type="button" @click="show = false" class="text-green-700 hover:text-green-900" aria-label="Close">&times;</button>
        </div>
    </div>
@endif
