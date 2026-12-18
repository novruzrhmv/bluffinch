@php
    $email = config('app.contact_email');
    $contact = '<a href="mailto:'.e($email).'" class="font-bold underline underline-offset-4">'.e($email).'</a>';
@endphp

<x-legal-page :title="__('Terms')">
    <section>
        <h2>{{ __('Playing') }}</h2>
        <ul>
            <li>{{ __('Bluffinch is free. Play fairly and be kind to the people you play with.') }}</li>
            <li>{{ __('Public games are for people aged :age or over.', ['age' => \App\Services\Game::PUBLIC_MIN_AGE]) }}</li>
        </ul>
    </section>

    <section>
        <h2>{{ __('What you write') }}</h2>
        <ul>
            <li>{{ __('Do not write anything hateful, sexual or threatening, and never anyone\'s personal details.') }}</li>
            <li>{{ __('In public games other players can report you. A player reported by enough of the others is removed from the game, and a person reads the report.') }}</li>
        </ul>
    </section>

    <section>
        <h2>{{ __('The facts') }}</h2>
        <p>{!! __('Every fact comes from a source we checked, but mistakes happen. If you find one, write to :email.', ['email' => $contact]) !!}</p>
    </section>

    <section>
        <h2>{{ __('No promises') }}</h2>
        <p>{{ __('The game is offered as it is. It may change, pause or stop at any time.') }}</p>
    </section>
</x-legal-page>
