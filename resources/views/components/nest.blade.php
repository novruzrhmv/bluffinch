@props(['bird' => null, 'mood' => null, 'shell' => 'egg', 'lid' => 'hat'])

{{-- A bird sitting in the bottom half of its egg. The top half is worn as a hat, left loose for the page to move, or gone. --}}
<div aria-hidden="true" {{ $attributes->class(['nest', 'is-hatted' => $lid === 'hat']) }}>
    <x-art :name="$shell.'b'" class="shell" />
    @if ($bird)
        <x-bird :$bird :$mood />
    @endif
    <x-art :name="$shell.'f'" class="shell" />
    @if ($lid)
        <x-art :name="$shell.'t'" class="shell lid" />
    @endif
    {{ $slot }}
</div>
