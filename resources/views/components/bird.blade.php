@props(['bird'])

<svg {{ $attributes->class('shrink-0') }} viewBox="0 0 64 64" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><use href="#bird-{{ $bird->value }}" /></svg>
