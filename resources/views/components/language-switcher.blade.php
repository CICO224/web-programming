{{-- EN / ID pill. The choice is kept in a cookie (LocaleController, SetLocale). --}}
<form method="POST" action="{{ route('locale.update') }}" {{ $attributes }}>
    @csrf
    <div class="segmented" role="group" aria-label="{{ __('Language') }}">
        @foreach (config('app.supported_locales') as $code => $name)
            <button type="submit" name="locale" value="{{ $code }}" lang="{{ $code }}" title="{{ $name }}" aria-label="{{ $name }}"
                    aria-pressed="{{ app()->getLocale() === $code ? 'true' : 'false' }}"
                    @class(['segment min-w-[40px] justify-center uppercase', 'segment-active' => app()->getLocale() === $code])>{{ $code }}</button>
        @endforeach
    </div>
</form>
