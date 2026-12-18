@props(['kind'])

<span aria-hidden="true" {{ $attributes->class(['block shrink-0', match ($kind) {
    'circle' => 'rounded-full bg-red',
    'square' => 'bg-blue',
    'triangle' => 'triangle bg-yellow',
}]) }}></span>
