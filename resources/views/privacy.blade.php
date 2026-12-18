@php
    $email = config('app.contact_email');
    $contact = '<a href="mailto:'.e($email).'" class="font-bold underline underline-offset-4">'.e($email).'</a>';
@endphp

<x-legal-page :title="__('Privacy')">
    <section>
        <h2>{{ __('Who runs Bluffinch') }}</h2>
        <p>{!! __(':operator runs Bluffinch. Write to :email about anything on this page.', ['operator' => e(config('app.operator')), 'email' => $contact]) !!}</p>
    </section>

    <section>
        <h2>{{ __('What we keep') }}</h2>
        <ul>
            <li>{{ __('The nickname you choose, your bird, your score and the answers you write. The other players in your room see them.') }}</li>
            <li>{{ __('One cookie, which remembers your seat and your language. It ends :hours hours after your last visit.', ['hours' => intdiv(config('session.lifetime'), 60)]) }}</li>
            <li>{{ __('Your internet address, to stop one address from opening too many rooms or seats. These counts are forgotten within an hour.') }}</li>
            <li>{{ __('Server logs, which also hold your internet address, to find faults and abuse. They are deleted after :days days.', ['days' => config('logging.channels.daily.max_files')]) }}</li>
            <li>{{ __('Your sound setting stays on your phone and is never sent to us.') }}</li>
        </ul>
    </section>

    <section>
        <h2>{{ __('How long') }}</h2>
        <ul>
            <li>{{ __('A room, with its players and answers, is deleted a day after its last move.') }}</li>
            <li>{{ __('When a player in a public game is reported, their nickname and their answers in that game are kept for a reviewer. They are deleted once reviewed, and at the latest after :days days.', ['days' => \App\Models\Report::KEPT_DAYS]) }}</li>
        </ul>
    </section>

    <section>
        <h2>{{ __('What we never do') }}</h2>
        <p>{{ __('No accounts, no ads, no analytics and no tracking. We do not sell or share anything. The game runs on a server rented from a hosting company, which stores the data for us and may not use it for anything else.') }}</p>
    </section>

    <section>
        <h2>{{ __('Your rights') }}</h2>
        <p>{!! __('You can ask to see what we keep about you, or to have it deleted. There are no accounts, so write to :email with your nickname and room code.', ['email' => $contact]) !!}</p>
    </section>
</x-legal-page>
