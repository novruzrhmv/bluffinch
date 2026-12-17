<div {{ $attributes->class('liar-plate relative aspect-[420/390] text-sm leading-tight font-bold sm:text-base lg:text-xl') }}>
    <svg viewBox="0 0 420 390" role="img" aria-labelledby="liar-plate-title" xmlns="http://www.w3.org/2000/svg" class="size-full">
        <title id="liar-plate-title">{{ __('A finch with three signs of lying, watched by a doubtful chick') }}</title>
        <defs>
            <path id="liar-body" d="M274 112c38-2 64 22 66 54 2 34-6 52-12 74-12 50-54 92-112 96-54 4-96-24-112-60-8-22 4-38 20-50 28-22 56-34 78-58 16-18 30-54 72-56Z" />
            <clipPath id="liar-body-edge"><use href="#liar-body" /></clipPath>
        </defs>

        <g stroke-linecap="round" stroke-linejoin="round">
            <g class="stroke-sun" fill="none" stroke-width="7">
                <path d="M206 322 200 366M240 320 238 366" />
                <path d="M238 366 190 386M238 366l26 20" />
                <path d="M200 366 250 386M200 366l-24 20" />
            </g>

            <g transform="rotate(-6 222 330)">
                <path class="fill-ink" d="M112 276 22 306l16 12-22 18 34 2 92-32Z" />
                <g transform="rotate(-16 285 165)">
                    <path class="fill-sun" d="M244 124c-16-10-27-24-31-43 17 3 29 10 37 20-2-16 1-31 10-45 11 13 16 27 15 42 7-9 16-15 28-18-1 18-9 33-24 44Z" />
                </g>
                <use class="fill-coral" href="#liar-body" />
                <path class="fill-sun" d="M338 198c4 54-36 132-122 138-28 2-52-6-70-18 56-2 116-38 136-90 10-22 30-32 56-30Z" />
                <path class="stroke-coral" fill="none" stroke-width="14" clip-path="url(#liar-body-edge)" d="M130 246c30-46 96-46 122-10-10 40-54 64-100 58-30-4-56 2-78 12 16-20 38-40 56-60Z" />
                <path class="fill-ink" d="M130 246c30-46 96-46 122-10-10 40-54 64-100 58-30-4-56 2-78 12 16-20 38-40 56-60Z" />
                <path class="stroke-sun" fill="none" stroke-width="6" d="M150 266c26-18 52-22 78-14M158 284c22-8 42-12 62-12" />
                <g transform="rotate(-16 285 165)">
                    <path class="fill-ink" d="M280 146c22-12 50-4 59 16l1 20c-20 6-44 0-60-14-6-8-6-16 0-22Z" />
                    <path class="fill-sun" d="M336 152l58 26-56 5Z" />
                    <path class="fill-ink" d="M338 183l42-3-44 17Z" />
                    <circle class="fill-mist" cx="309" cy="161" r="13" />
                    <circle class="liar-pupil fill-ink" cx="302" cy="159" r="6" />
                </g>
            </g>

            <g transform="translate(-24 0)">
                <path class="stroke-sun" fill="none" stroke-width="5" d="M92 374v13M108 374v13" />
                <path class="fill-mist" d="M66 368c-4-30 14-52 40-51 24 1 37 20 33 40-4 18-20 24-40 24-16 0-31-2-33-13Z" />
                <path class="fill-ink" d="M72 360c8-14 26-16 36-4-4 14-28 18-36 4Z" />
                <path class="fill-sun" d="M136 334l21-9-16 23Z" />
                <circle class="fill-ink" cx="121" cy="339" r="5" />
                <path class="stroke-ink" fill="none" stroke-width="4" d="M111 331l18-2" />
            </g>

            <path class="stroke-mist" fill="none" stroke-width="2.5" d="M130 52 163 100M346 72 299 134M274 366 258 374" />
        </g>
    </svg>

    <p class="absolute right-[57%] bottom-[88%] whitespace-nowrap">{{ __('Suddenly an expert') }}</p>
    <p class="absolute bottom-[83%] left-[69%] whitespace-nowrap">{{ __('Looks away') }}</p>
    <p class="absolute top-[93%] left-[67%] -translate-y-1/2 whitespace-nowrap">{{ __('Crossed toes') }}</p>
</div>
