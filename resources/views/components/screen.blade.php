{{-- The frame of every page outside a room: the bar, the menu and one column of content. --}}
@props(['back' => true])

<div class="screen">
    <x-bar :$back />
    <main class="flex flex-1 flex-col">{{ $slot }}</main>
</div>
<x-menu />
