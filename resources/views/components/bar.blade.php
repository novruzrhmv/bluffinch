@props(['back' => false])

<header {{ $attributes->class('relative z-20 flex min-h-12 shrink-0 items-center gap-2') }}>
    @if ($back)
        <a href="{{ route('home') }}" class="btn btn-alt btn-icon" aria-label="{{ __('Back to the start') }}"><x-icon name="caret-left" /></a>
    @endif

    <div class="min-w-0 flex-1 font-extrabold">
        @if ($slot->isEmpty())
            <x-locale-switch />
        @else
            {{ $slot }}
        @endif
    </div>

    <button type="button" wire:ignore data-sound aria-pressed="false" aria-label="{{ __('Sound') }}" class="btn btn-alt btn-icon">
        <x-icon name="speaker-high" class="sound-on" />
        <x-icon name="speaker-slash" class="sound-off" />
    </button>
    <button type="button" data-opens="menu" class="btn btn-alt btn-icon" aria-label="{{ __('Menu') }}"><x-icon name="dots-three" /></button>
</header>
