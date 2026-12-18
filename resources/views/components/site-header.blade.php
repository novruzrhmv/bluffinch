@props(['sound' => false])

<header class="flex items-center justify-between gap-4 px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-[max(1.25rem,env(safe-area-inset-top))] lg:px-10 lg:pt-8">
    <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-2.5 text-2xl leading-none font-semibold tracking-[-0.035em] lowercase">
        <span class="flex items-center gap-1">
            <x-shape kind="circle" class="size-3.5" />
            <x-shape kind="square" class="size-3.5" />
            <x-shape kind="triangle" class="size-3.5" />
        </span>
        {{ config('app.name') }}
    </a>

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
                    class="min-h-11 min-w-11 cursor-pointer border-2 border-transparent px-2.5 font-semibold lowercase transition-colors ease-straight hover:border-ink aria-pressed:bg-ink aria-pressed:text-sheet"
                >{{ $code }}</button>
            @endforeach
        </form>
    </div>
</header>
