{{-- The inner frame measures the room, because Chrome reads a stretched flex item itself as having no height. --}}
<div aria-hidden="true" {{ $attributes->class('stage') }}>
    <div class="absolute inset-0 [container-type:size]">
        <div class="board">{{ $slot }}</div>
    </div>
</div>
