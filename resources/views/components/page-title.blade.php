@props(['bird', 'mood' => 'sly'])

<div class="flex items-end justify-between gap-4 pt-4 pb-5">
    <div class="min-w-0">
        <h1 tabindex="-1" class="title">{{ $slot }}</h1>
        @isset($note)
            <p class="mt-1.5 leading-snug">{{ $note }}</p>
        @endisset
    </div>
    <x-nest :$bird :$mood class="-mr-4 -mb-2 [--egg:8.5rem]" />
</div>
