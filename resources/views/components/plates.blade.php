@props(['top', 'drawing' => false])

<div {{ $attributes->class('flex min-h-dvh flex-col lg:grid lg:grid-cols-[7fr_5fr]') }}>
    <div @class(['flex flex-col lg:sticky lg:top-0 lg:h-dvh', 'grow' => $drawing])>
        {{ $top }}
    </div>

    <main @class([
        'bg-sun px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-7 pb-[max(1.75rem,env(safe-area-inset-bottom))] text-ink [--ring:var(--color-ink)] short:pt-5 short:pb-[max(1rem,env(safe-area-inset-bottom))] lg:flex lg:flex-col lg:justify-center lg:px-12',
        'grow' => ! $drawing,
    ])>
        <div class="mx-auto w-full max-w-md lg:mx-0">
            {{ $slot }}
        </div>
    </main>
</div>
