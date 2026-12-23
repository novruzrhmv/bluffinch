@props(['name'])

<img src="{{ Vite::asset("resources/images/{$name}.webp") }}" {{ $attributes->merge(['alt' => '', 'draggable' => 'false']) }}>
