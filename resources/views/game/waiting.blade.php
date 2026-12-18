@php
    $seated = $room->seatedPlayers()->get();
    $readyIds = $room->progress()['ready'];
@endphp

{{-- Players who are done light up; the line names whoever the room is still waiting for. --}}
<div
    x-data="waiting(@js($seated->map(fn ($seat) => ['id' => $seat->id, 'name' => $seat->nickname])->values()), @js($readyIds), {{ $player->id }}, @js(app()->getLocale()), { waiting: @js(__('Waiting for :names.')), rest: @js(__('Everyone else is ready.')) })"
    class="mt-6"
>
    <ul class="flex flex-wrap gap-1.5" aria-hidden="true">
        @foreach ($seated as $seat)
            <li wire:key="waiting-{{ $seat->id }}">
                <x-bird
                    :bird="$seat->bird"
                    :data-ready="in_array($seat->id, $readyIds, true) ?: null"
                    x-bind:data-ready="isReady({{ $seat->id }}, ready)"
                    class="size-10 border-2 border-ink bg-sheet grayscale transition-[background-color,border-color,filter] duration-300 ease-straight data-ready:border-blue data-ready:bg-blue data-ready:grayscale-0"
                />
            </li>
        @endforeach
    </ul>
    <p class="mt-2.5 min-h-[1.5em]" aria-live="polite" x-text="note(ready)"></p>
</div>
