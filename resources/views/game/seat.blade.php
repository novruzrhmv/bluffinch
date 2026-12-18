@use('App\Enums\Phase')

@php
    $others = $room->seatedPlayers()->whereKeyNot($player->id)->get();
    $canRejoin = in_array($room->phase, [Phase::Lobby, Phase::Finished], true);
@endphp

<div class="mt-6 grid justify-items-start">
    @if ($others->isNotEmpty() && $room->is_public)
        @php($reportedIds = $player->reports()->pluck('reported_id'))
        <details wire:ignore.self class="w-full">
            <summary class="quiet-btn">{{ __('Report a player') }}</summary>
            <ul class="mt-1 mb-3 grid gap-2">
                @foreach ($others as $other)
                    <li wire:key="report-{{ $other->id }}">
                        @if ($reportedIds->contains($other->id))
                            <p class="flex min-h-12 items-center justify-center text-base font-bold">{{ __('You reported :name.', ['name' => $other->nickname]) }}</p>
                        @else
                            <button type="button" wire:click="report({{ $other->id }})" wire:confirm="{{ __('Report :name? We will read their name and answers. If enough players report them, they are out of the game.', ['name' => $other->nickname]) }}" class="btn w-full">
                                <span class="truncate">{{ $other->nickname }}</span>
                            </button>
                        @endif
                    </li>
                @endforeach
            </ul>
        </details>
    @elseif ($others->isNotEmpty() && $room->host()->is($player))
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
