@use('App\Enums\Phase')

@php
    $others = $room->seatedPlayers()->whereKeyNot($player->id)->get();
    $canRejoin = in_array($room->phase, [Phase::Lobby, Phase::Finished], true);
@endphp

<div class="mt-6 grid justify-items-start">
    @if ($others->isNotEmpty() && $room->host()->is($player))
        <details wire:ignore.self class="w-full">
            <summary class="quiet-btn">{{ __('Remove a player') }}</summary>
            <ul class="mt-1 mb-3 grid gap-2">
                @foreach ($others as $other)
                    <li wire:key="remove-{{ $other->id }}">
                        <button type="button" wire:click="remove({{ $other->id }})" wire:confirm="{{ __('Remove :name from the room?', ['name' => $other->nickname]) }}" class="btn w-full">
                            <span class="truncate">{{ $other->nickname }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </details>
    @endif

    <button type="button" wire:click="leave" wire:confirm="{{ $canRejoin ? __('Leave this room?') : __('Leave now? You cannot rejoin this game.') }}" class="quiet-btn">{{ __('Leave the room') }}</button>
</div>
