<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="theme-color" content="#ffe66b">
        <meta name="description" content="{{ __('A party game of strange facts and convincing lies, for 3 to 12 players.') }}">
        <title>{{ config('app.name') }}</title>
        <link rel="manifest" href="/manifest.webmanifest">
        <link rel="icon" href="/favicon.ico" sizes="48x48">
        <link rel="icon" href="/icon-192.png" type="image/png" sizes="192x192">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-dvh font-sans text-[1.0625rem] font-bold text-ink antialiased">
        {{--
        THESIS: Every answer is an egg. The room watches it shake, crack, and give up the liar inside. Refuses the diamond quiz show and its podium.
        OWN-WORLD: Glossy vinyl toys on a sunny shelf. Red acts, teal opens and chooses, cream panels hold words, gold is kept for the truth and the winner. Cherry Bomb One for what is shouted, M PLUS Rounded 1c for what is read.
        STORY: Your friends are lying. Start a room, write a fake, find the truth, then see who fooled whom.
        FIRST VIEWPORT: The toy wordmark, one line of tease, three eggs with a sly bird already out of the middle one, and the red start button in thumb reach.
        FORM: The user's pick of three playable directions, "Hatch".
        FINISH: reviewed independently on 23 December 2026, verdict "ship"; the system is written down in DESIGN.md
        --}}
        <x-icon-sprite />
        {{ $slot }}
    </body>
</html>
