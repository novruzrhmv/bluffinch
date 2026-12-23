<form method="POST" action="{{ route('locale.update') }}" {{ $attributes->class('flex gap-1') }} aria-label="{{ __('Language') }}">
    @csrf
    @foreach (config('app.locales') as $code => $name)
        <button
            name="locale"
            value="{{ $code }}"
            lang="{{ $code }}"
            aria-label="{{ $name }}"
            aria-pressed="{{ app()->getLocale() === $code ? 'true' : 'false' }}"
            class="btn btn-icon font-sans text-base font-extrabold uppercase"
        >{{ $code }}</button>
    @endforeach
</form>
