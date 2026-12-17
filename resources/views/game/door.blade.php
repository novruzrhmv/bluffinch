@use('App\Enums\Phase')

<x-plates>
    <x-slot:top>
        <x-site-header />
        <x-plate-title>
            {{ __('Room :code', ['code' => $room->code]) }}
            <x-slot:note>{{ __('Opened by :name.', ['name' => $room->players()->value('nickname')]) }}</x-slot:note>
        </x-plate-title>
    </x-slot:top>

    @if ($room->phase === Phase::Lobby)
        <form wire:submit="join" class="grid gap-5">
            <x-nickname-field />
            <button class="btn btn-primary">{{ __('Take a seat') }}</button>
        </form>
    @else
        <p class="text-2xl title">{{ __('This game has already started.') }}</p>
        <a href="{{ route('home') }}" class="btn mt-5">{{ __('Back to the start') }}</a>
    @endif
</x-plates>
