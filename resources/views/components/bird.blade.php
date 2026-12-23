@props(['bird', 'mood' => null, 'size' => null])

<span {{ $attributes->class(['bird', "bird-{$bird->value}", "is-{$mood}" => $mood])->style(["--size: {$size}" => $size]) }}></span>
