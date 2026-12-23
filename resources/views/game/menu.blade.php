@use('App\Enums\Phase')

@php
    $others = $player === null ? collect() : $room->seatedPlayers()->whereKeyNot($player->id)->get();
    $isReporting = $room->is_public;
    $canName = $others->isNotEmpty() && ($isReporting || $room->host()->is($player));
    $canRejoin = in_array($room->phase, [Phase::Lobby, Phase::Finished], true);
    $title = $isReporting ? __('Report a player') : __('Remove a player');
@endphp

<x-menu language :tagging="! $room->is_public">
    @if ($canName)
        <button type="button" data-opens="players" class="btn btn-row"><x-icon :name="$isReporting ? 'flag' : 'user-minus'" />{{ $title }}</button>
    @endif
    @if ($player !== null)
        <button type="button" data-opens="leave" class="btn btn-row btn-danger"><x-icon name="sign-out" />{{ __('Leave the room') }}</button>
    @endif
</x-menu>

@if ($canName)
    @php($reportedIds = $isReporting ? $player->reports()->pluck('reported_id') : collect())

    <x-sheet id="players" :$title x-data="{ chosen: null }" x-on:close="chosen = null">
        <ul class="grid grid-cols-4 gap-x-1 gap-y-2">
            @foreach ($others as $other)
                <li wire:key="other-{{ $other->id }}" class="min-w-0">
                    @if ($reportedIds->contains($other->id))
                        <p class="grid justify-items-center gap-1 py-1 text-center text-sm leading-tight">
                            <x-face :bird="$other->bird" size="4.25rem" class="grayscale" />
                            {{ __('You reported :name.', ['name' => $other->nickname]) }}
                        </p>
                    @else
                        <button type="button" x-on:click="chosen = @js(['id' => $other->id, 'name' => $other->nickname])" x-bind:aria-pressed="chosen?.id === {{ $other->id }}" class="pick-face">
                            <x-face :bird="$other->bird" size="4.25rem" />
                            <span class="name max-w-full truncate">{{ $other->nickname }}</span>
                        </button>
                    @endif
                </li>
            @endforeach
        </ul>

        <div x-show="chosen" x-cloak class="grid gap-2.5">
            <p class="leading-snug" x-text="@js($isReporting ? __('Report :name? We will read their name and answers. If enough players report them, they are out of the game.') : __('Remove :name from the room?')).replace(':name', () => chosen?.name)"></p>
            <button type="button" x-on:click="$wire.{{ $isReporting ? 'report' : 'remove' }}(chosen.id); chosen = null" class="btn btn-primary">{{ $isReporting ? __('Send the report') : __('Remove') }}</button>
        </div>
    </x-sheet>
@endif

@if ($player !== null)
    <x-sheet id="leave" :title="__('Leave the room')">
        <p>{{ $canRejoin ? __('Leave this room?') : __('Leave now? You cannot rejoin this game.') }}</p>
        <button type="button" wire:click="leave" class="btn btn-primary">{{ __('Leave') }}</button>
    </x-sheet>
@endif
