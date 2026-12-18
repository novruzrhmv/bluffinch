@props(['sound' => false])

<header class="flex items-center justify-between gap-4 px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-[max(1.25rem,env(safe-area-inset-top))] lg:px-10 lg:pt-8">
    <a href="{{ route('home') }}" class="rounded-lg text-2xl font-black tracking-tight">{{ config('app.name') }}</a>

    <div class="flex gap-1">
        @if ($sound)
            <x-sound-switch />
        @endif

        <form method="POST" action="{{ route('locale.update') }}" class="flex gap-1" aria-label="{{ __('Language') }}">
            @csrf
            @foreach (config('app.locales') as $code => $name)
                <button
                    name="locale"
                    value="{{ $code }}"
                    lang="{{ $code }}"
                    aria-label="{{ $name }}"
                    aria-pressed="{{ app()->getLocale() === $code ? 'true' : 'false' }}"
                    class="min-h-11 min-w-11 cursor-pointer rounded-lg px-3 font-bold uppercase transition-colors ease-settle hover:bg-ink/25 aria-pressed:bg-mist aria-pressed:text-ink"
                >{{ $code }}</button>
            @endforeach
        </form>
    </div>
</header>
