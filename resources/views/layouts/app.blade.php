<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#f3f3ef">
        <meta name="description" content="{{ __('A party game of strange facts and convincing lies, for 3 to 12 players.') }}">
        <title>{{ config('app.name') }}</title>
        <link rel="manifest" href="/manifest.webmanifest">
        <link rel="icon" href="/favicon.ico" sizes="48x48">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-dvh bg-paper font-sans text-lg text-ink antialiased">
        <!--
        THESIS: Every round is one composition exercise: a truth, some lies, the players. Refuses the candy quiz show with glossy buttons and a podium.
        OWN-WORLD: Worktable white with a faint grid, ink lines, primaries by role. Red circle marks what is chosen or true, blue square holds structure and the players' tiles, yellow triangle warns. One geometric sans, lowercase headlines, square corners.
        STORY: Your friends are lying. Start a room, write a fake, find the truth.
        FIRST VIEWPORT: On phones the lowercase headline sits on the grid; under it a red circle, a yellow triangle and a blue square holding a bird, crossed by two ink lines. The red start button with its white dot sits in thumb reach below.
        FORM: Bauhaus foundation workshop, catalog challenger chosen over position 6 of 7, seed 2ed6b2c6.
        FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, and DESIGN.md
        -->
        <x-bird-sprite />
        {{ $slot }}
    </body>
</html>
