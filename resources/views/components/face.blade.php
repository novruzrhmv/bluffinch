@props(['bird', 'mood' => null, 'size' => '2.75rem'])

<span aria-hidden="true" {{ $attributes->class(['face', "bird-{$bird->value}", "is-{$mood}" => $mood])->style("--size: {$size}") }}></span>
