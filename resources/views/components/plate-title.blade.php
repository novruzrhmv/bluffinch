<div class="px-[max(1.5rem,env(safe-area-inset-left),env(safe-area-inset-right))] pt-8 pb-7 short:pt-5 short:pb-5 lg:my-auto lg:px-10">
    <h1 tabindex="-1" class="text-4xl leading-none title break-words lg:text-7xl">{{ $slot }}</h1>
    @isset($note)
        <p class="mt-2">{{ $note }}</p>
    @endisset
</div>
