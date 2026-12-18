@props(['title'])

<x-layouts::app>
    <x-plates>
        <x-slot:top>
            <x-site-header />
            <x-plate-title>
                {{ $title }}
                <x-slot:note>{{ __('Last changed :date.', ['date' => \Illuminate\Support\Carbon::parse('2026-12-18')->translatedFormat('j F Y')]) }}</x-slot:note>
            </x-plate-title>
        </x-slot:top>

        <div class="grid gap-7 leading-snug [&_h2]:text-2xl [&_h2]:font-semibold [&_h2]:tracking-[-0.02em] [&_li]:mt-2 [&_p]:mt-2 [&_ul]:list-disc [&_ul]:pl-5">
            {{ $slot }}
        </div>

        <a href="{{ route('home') }}" class="quiet-btn mt-7 inline-block">{{ __('Back to the game') }}</a>
    </x-plates>
</x-layouts::app>
