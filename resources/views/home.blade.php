<x-layouts::app>
    <x-plates drawing>
        <x-slot:top>
            <x-site-header />

            <div class="flex grow flex-col px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-7 short:pt-3 lg:px-10 lg:pt-12">
                <h1 class="max-w-[11ch] text-6xl leading-[0.86] title text-balance short:text-5xl lg:text-8xl">{{ __('Your friends are lying.') }}</h1>

                {{-- The game in three shapes: the truth, a lie, and a player. The square stands on the line where the sheet begins. --}}
                <svg viewBox="0 0 360 290" preserveAspectRatio="xMidYMax meet" aria-hidden="true" class="mt-5 max-h-[32dvh] w-full grow short:mt-3 lg:max-h-[58dvh]">
                    <path class="stroke-ink" stroke-width="2" d="M0 236H360M254 0V290" />
                    <circle class="settle fill-red" style="--from: -56px 0" cx="126" cy="134" r="88" />
                    <path class="settle fill-yellow" style="--from: 0 -56px; --delay: 90ms" d="M214 30 298 176H130Z" />
                    <g class="settle" style="--from: 56px 0; --delay: 180ms">
                        <rect class="fill-blue" x="196" y="170" width="120" height="120" />
                        <use href="#bird-hoopoe" x="196" y="170" width="120" height="120" />
                    </g>
                    <circle class="fill-ink" cx="44" cy="236" r="7" />
                </svg>
            </div>
        </x-slot:top>

        <p class="max-w-[34ch] leading-snug short:text-base lg:text-xl">{{ __('One strange fact. One truth. A flock of convincing fakes. Spot the real one.') }}</p>

        <div class="mt-5 grid gap-2 short:mt-3 lg:mt-9">
            <a href="{{ route('start') }}" class="btn btn-primary">{{ __('Start a room') }}</a>
            <a href="{{ route('join') }}" class="btn">{{ __('Enter a code') }}</a>
            <a href="{{ route('play') }}" class="btn">{{ __('Play now') }}</a>
        </div>

        <p class="mt-3 flex gap-6 short:mt-1"><a href="{{ route('privacy') }}" class="quiet-btn">{{ __('Privacy') }}</a><a href="{{ route('terms') }}" class="quiet-btn">{{ __('Terms') }}</a></p>
    </x-plates>
</x-layouts::app>
