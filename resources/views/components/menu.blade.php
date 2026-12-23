@use('App\Enums\Bird')
@props(['tagging' => true, 'language' => false])

@php
    $rules = [
        [Bird::Hoopoe, 'sly', __('Write a fake.'), __('A strange but true fact appears with a blank. Fill it with a lie your friends will believe.')],
        [Bird::Peacock, 'happy', __('Find the truth.'), __('Every answer is shown together. Pick the one you think is true for 3 points.')],
        [Bird::Toucan, 'shocked', __('Fool your friends.'), __('Every player who picks your fake gives you 2 points. The last round counts double.')],
        ...($tagging ? [[Bird::Owl, 'sly', __('Catch a liar.'), __('Guess who wrote a fake for 1 point. Guess wrong and its author gets the point.')]] : []),
    ];
@endphp

<x-sheet id="menu" :title="__('Menu')">
    @if ($language)
        <x-locale-switch />
    @endif
    <button type="button" data-opens="how-to-play" class="btn btn-row"><x-icon name="question" />{{ __('How to play') }}</button>
    {{ $slot }}
    <p class="flex gap-6"><a href="{{ route('privacy') }}" class="quiet-link">{{ __('Privacy') }}</a><a href="{{ route('terms') }}" class="quiet-link">{{ __('Terms') }}</a></p>
</x-sheet>

<x-sheet id="how-to-play" :title="__('How to play')">
    <ol class="grid gap-2">
        @foreach ($rules as [$bird, $mood, $rule, $explanation])
            <li class="grid grid-cols-[4.5rem_1fr] items-center gap-3">
                <x-bird :$bird :$mood size="4.5rem" />
                <p class="text-base leading-snug"><strong class="block text-lg leading-tight font-extrabold text-berry">{{ $rule }}</strong> {{ $explanation }}</p>
            </li>
        @endforeach
    </ol>
</x-sheet>
