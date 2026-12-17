<x-layouts::app>
    <div class="flex min-h-dvh flex-col lg:grid lg:grid-cols-[7fr_5fr]">
        <div class="flex grow flex-col lg:min-h-dvh">
            <header class="flex items-center justify-between gap-4 px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-[max(1.25rem,env(safe-area-inset-top))] lg:px-10 lg:pt-8">
                <p class="text-2xl font-black tracking-tight">{{ config('app.name') }}</p>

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
            </header>

            <x-liar-plate class="mx-auto mt-auto" />
        </div>

        <main class="bg-sun px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-7 pb-[max(1.75rem,env(safe-area-inset-bottom))] text-ink [--ring:var(--color-ink)] short:pt-5 short:pb-[max(1rem,env(safe-area-inset-bottom))] lg:flex lg:flex-col lg:justify-center lg:px-12">
            <div class="mx-auto w-full max-w-md lg:mx-0">
                <h1 class="text-5xl leading-[0.95] font-black tracking-tight text-balance [word-spacing:0.08em] short:text-4xl lg:text-7xl">{{ __('Your friends are lying.') }}</h1>
                <p class="mt-3 max-w-[34ch] leading-snug font-medium short:mt-2 short:text-base lg:mt-5 lg:text-xl">{{ __('One strange fact. One truth. A flock of convincing fakes. Spot the real one.') }}</p>

                <p id="rooms-closed" class="mt-5 text-base font-bold short:mt-3 lg:mt-8">{{ __('Rooms are not open yet.') }}</p>

                <div class="mt-3 grid grid-cols-2 gap-3 short:gap-2">
                    <button disabled aria-describedby="rooms-closed" class="btn col-span-2 enabled:bg-ink enabled:text-sun">{{ __('Start a room') }}</button>
                    <button disabled aria-describedby="rooms-closed" class="btn">{{ __('Enter a code') }}</button>
                    <button disabled aria-describedby="rooms-closed" class="btn">{{ __('Play now') }}</button>
                </div>
            </div>
        </main>
    </div>
</x-layouts::app>
