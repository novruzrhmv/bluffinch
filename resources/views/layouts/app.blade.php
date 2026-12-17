<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#0f6b66">
        <meta name="description" content="{{ __('A party game of strange facts and convincing lies, for 3 to 12 players.') }}">
        <title>{{ config('app.name') }}</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-dvh bg-lagoon font-sans text-lg font-medium text-mist antialiased [--ring:var(--color-mist)]">
        {{--
        THESIS: A field guide to liars. Every fake answer is a mimic, and the page points at what gives it away. Refuses the purple quiz show with a mascot and rounded cards.
        OWN-WORLD: Flat plates of lagoon, sun and coral with ink. Cut-shape birds, fine pointer lines, sturdy humanist sans. No gradients, glass or cards.
        STORY: Your friends are lying, here are the signs, start a room.
        FIRST VIEWPORT: On phones the liar stands on the edge of the sun plate, nose in the air, three marks pointed out, a doubtful chick behind it. Headline and actions sit below it in thumb reach; side by side on wide screens.
        FORM: Bird identification plate, position 4 of 7, seed 79359bc6.
        FINISH: reviewed with verdict "ship", system recorded in DESIGN.md
        --}}
        {{ $slot }}
    </body>
</html>
