@props(['shape' => null])

<div class="flex items-end justify-between gap-6 px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-8 pb-7 short:pt-5 short:pb-5 lg:my-auto lg:px-10">
    <div class="min-w-0">
        <h1 tabindex="-1" class="text-5xl leading-[0.9] title break-words lg:text-8xl">{{ $slot }}</h1>
        @isset($note)
            <p class="mt-3 lg:text-xl">{{ $note }}</p>
        @endisset
    </div>

    @if ($shape)
        <x-shape :kind="$shape" class="size-14 lg:size-36" />
    @endif
</div>
