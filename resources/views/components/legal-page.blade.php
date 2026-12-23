@props(['title'])

<x-layouts::app>
    <x-screen>
        <div class="mx-auto w-full max-w-2xl pt-6 pb-10">
            <h1 tabindex="-1" class="title">{{ $title }}</h1>
            <p class="mt-1">{{ __('Last changed :date.', ['date' => \Illuminate\Support\Carbon::parse('2026-12-18')->translatedFormat('j F Y')]) }}</p>

            <div class="mt-5 grid gap-6 rounded-3xl bg-shell p-5 leading-snug lg:p-8 [&_h2]:font-display [&_h2]:text-2xl [&_h2]:font-normal [&_h2]:text-berry [&_li]:mt-2 [&_p]:mt-2 [&_ul]:list-disc [&_ul]:pl-5">
                {{ $slot }}
            </div>

            <a href="{{ route('home') }}" class="btn btn-primary mt-6">{{ __('Back to the game') }}</a>
        </div>
    </x-screen>
</x-layouts::app>
