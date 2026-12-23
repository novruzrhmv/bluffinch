@php
    $round = $room->round();
    $answers = $round->answers()->get();
    $suspects = $room->players()->whereKeyNot($player->id)->get();
@endphp

@if ($isReady)
    <div class="flex flex-1 flex-col lg:grid lg:flex-none lg:grid-cols-2 lg:items-start lg:gap-x-14 lg:pt-8">
        @include('game.question', ['fill' => $round->picks()->whereBelongsTo($player)->first()->answer->shown($room->locale)])

        <div class="flex flex-1 flex-col">
            <h1 tabindex="-1" class="title mt-5 text-center lg:text-left">{{ __('Your pick is in.') }}</h1>
            @include('game.waiting')
        </div>
    </div>
@else
    <div
        x-data="{
            answers: @js($answers->mapWithKeys(fn ($option) => [$option->position => $option->shown($room->locale)])),
            birds: @js($suspects->mapWithKeys(fn ($suspect) => [$suspect->id => $suspect->bird->value])),
            asking: null,
            accuse(playerId) {
                $wire.taggedPosition = playerId && this.asking;
                $wire.taggedPlayerId = playerId;
            },
        }"
        class="flex flex-1 flex-col lg:grid lg:flex-none lg:grid-cols-2 lg:items-start lg:gap-x-14 lg:pt-8"
    >
        <div class="lg:sticky lg:top-10">
            @include('game.question', ['live' => 'answers[$wire.position]'])
            <div class="hidden lg:block">
                @include('game.waiting')
            </div>
        </div>

        <form wire:submit="pick" class="flex flex-1 flex-col">
            <fieldset class="mt-5 min-w-0 pb-2">
                <legend tabindex="-1" class="title">{{ __('Which one is true?') }}</legend>
                @unless ($room->is_public)
                    <p class="mt-1 leading-snug">{{ __('Tap a mask to guess who wrote an answer.') }}</p>
                @endunless

                <ul class="arrive mt-3 grid gap-2">
                    @foreach ($answers as $option)
                        <li wire:key="option-{{ $option->position }}" class="flex gap-1.5">
                            <label class="option min-w-0 flex-1">
                                <input type="radio" name="position" value="{{ $option->position }}" wire:model="position" class="sr-only" @disabled($option->player_id === $player->id)>
                                <span class="min-w-0 break-words" lang="{{ $room->locale }}">{{ $option->shown($room->locale) }}</span>
                                @if ($option->player_id === $player->id)
                                    <span class="ml-auto shrink-0 text-base">{{ __('yours') }}</span>
                                @endif
                                <x-icon name="check" />
                            </label>
                            @if (! $room->is_public && $option->player_id !== $player->id)
                                <button
                                    type="button"
                                    value="{{ $option->position }}"
                                    data-opens="suspects"
                                    x-on:click="asking = Number($el.value)"
                                    x-bind:data-tagged="$wire.taggedPosition === Number($el.value)"
                                    aria-label="{{ __('Who wrote “:answer”?', ['answer' => $option->shown($room->locale)]) }}"
                                    class="btn btn-alt mask-button group"
                                >
                                    <x-icon name="detective" class="text-2xl group-data-tagged:hidden" />
                                    <span class="face is-shocked hidden [--size:2.5rem] group-data-tagged:block" x-bind:class="`bird-${birds[$wire.taggedPlayerId]}`"></span>
                                </button>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </fieldset>

            <div class="action-bar">
                <x-field-error for="pick" />
                <x-field-error for="tag" />
                <button class="btn mt-1 min-h-16 pb-5 text-xl" x-bind:class="{ 'btn-primary': $wire.position !== null }">
                    <span x-show="$wire.position === null" @if ($position !== null) x-cloak @endif>{{ __('Pick an answer first') }}</span>
                    <span x-show="$wire.position !== null" @if ($position === null) x-cloak @endif>{{ __('Lock it in') }}</span>
                </button>
            </div>
        </form>

        @unless ($room->is_public)
            <x-sheet id="suspects" :title="__('Who wrote this?')">
                <p class="text-xl leading-tight font-extrabold break-words" lang="{{ $room->locale }}" x-text="answers[asking]"></p>
                <p class="leading-snug">{{ __('Guess right and you get 1 point. Guess wrong and its author gets it.') }}</p>
                <ul class="grid grid-cols-4 gap-x-1 gap-y-2">
                    @foreach ($suspects as $suspect)
                        <li wire:key="suspect-{{ $suspect->id }}" class="min-w-0">
                            <button type="button" data-closes x-on:click="accuse({{ $suspect->id }})" x-bind:aria-pressed="$wire.taggedPosition === asking && $wire.taggedPlayerId === {{ $suspect->id }}" class="pick-face">
                                <x-face :bird="$suspect->bird" mood="sly" size="4.25rem" />
                                <span class="name max-w-full truncate">{{ $suspect->nickname }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
                <button type="button" data-closes x-show="$wire.taggedPosition === asking" x-on:click="accuse(null)" class="btn"><x-icon name="x" />{{ __('No guess') }}</button>
            </x-sheet>
        @endunless
    </div>
@endif
