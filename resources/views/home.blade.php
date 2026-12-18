<x-layouts::app>
    <x-plates drawing>
        <x-slot:top>
            <x-site-header />

            <x-liar-plate class="mx-auto mt-auto" />
        </x-slot:top>

        <h1 class="text-5xl leading-[0.95] title text-balance short:text-4xl lg:text-7xl">{{ __('Your friends are lying.') }}</h1>
        <p class="mt-3 max-w-[34ch] leading-snug font-medium short:mt-2 short:text-base lg:mt-5 lg:text-xl">{{ __('One strange fact. One truth. A flock of convincing fakes. Spot the real one.') }}</p>

        <div class="mt-6 grid grid-cols-2 gap-3 short:mt-4 short:gap-2 lg:mt-9">
            <a href="{{ route('start') }}" class="btn btn-primary col-span-2">{{ __('Start a room') }}</a>
            <a href="{{ route('join') }}" class="btn">{{ __('Enter a code') }}</a>
            <a href="{{ route('play') }}" class="btn">{{ __('Play now') }}</a>
        </div>

        <p class="mt-4 flex gap-6 short:mt-2"><a href="{{ route('privacy') }}" class="quiet-btn">{{ __('Privacy') }}</a><a href="{{ route('terms') }}" class="quiet-btn">{{ __('Terms') }}</a></p>
    </x-plates>
</x-layouts::app>
