@php
    $progress = $room->progress();
@endphp

<p class="mt-3" aria-live="polite">{!! __(':ready of :count ready', [
    'ready' => '<span x-text="Math.max(ready, '.$progress['ready'].')">'.$progress['ready'].'</span>',
    'count' => $progress['seated'],
]) !!}</p>
