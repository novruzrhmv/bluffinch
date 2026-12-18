{{-- The four letters of the code, one on each shape. Read aloud as plain letters. --}}
<p class="sr-only">{{ $room->code }}</p>
<div aria-hidden="true" class="flex gap-2 text-5xl leading-none font-semibold lg:gap-3 lg:text-8xl">
    @foreach (str_split($room->code) as $index => $letter)
        <span @class([
            'grid size-[min(5rem,19vw)] justify-items-center lg:size-36',
            'items-center pt-[0.1em]' => $index !== 2,
            'rounded-full bg-red text-sheet' => $index === 0,
            'bg-blue text-sheet' => $index === 1,
            'triangle items-end bg-yellow pb-[0.08em]' => $index === 2,
            'bg-ink text-sheet' => $index === 3,
        ])>{{ $letter }}</span>
    @endforeach
</div>
