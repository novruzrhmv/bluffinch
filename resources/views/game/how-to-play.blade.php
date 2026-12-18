<section aria-labelledby="how-to-play" class="mt-8">
    <h2 id="how-to-play" class="text-3xl leading-none title">{{ __('How to play') }}</h2>

    <ol class="mt-4 grid gap-4 leading-snug">
        <li class="grid grid-cols-[1rem_1fr] gap-x-3">
            <x-shape kind="square" class="mt-1 size-4" />
            <p><strong class="font-semibold">{{ __('Write a fake.') }}</strong> {{ __('A strange but true fact appears with a blank. Fill it with a lie your friends will believe.') }}</p>
        </li>
        <li class="grid grid-cols-[1rem_1fr] gap-x-3">
            <x-shape kind="circle" class="mt-1 size-4" />
            <p><strong class="font-semibold">{{ __('Find the truth.') }}</strong> {{ __('Every answer is shown together. Pick the one you think is true for 3 points.') }}</p>
        </li>
        <li class="grid grid-cols-[1rem_1fr] gap-x-3">
            <x-shape kind="triangle" class="mt-0.5 size-4" />
            <p><strong class="font-semibold">{{ __('Fool your friends.') }}</strong> {{ __('Every player who picks your fake gives you 2 points. The last round counts double.') }}</p>
        </li>
        @unless ($room->is_public)
            <li class="grid grid-cols-[1rem_1fr] gap-x-3">
                <span aria-hidden="true" class="mt-1.5 size-2.5 justify-self-center rounded-full bg-ink"></span>
                <p><strong class="font-semibold">{{ __('Catch a liar.') }}</strong> {{ __('Guess who wrote a fake for 1 point. Guess wrong and its author gets the point.') }}</p>
            </li>
        @endunless
    </ol>
</section>
