<?php

use App\Models\Report;

beforeEach(fn () => config(['app.operator' => 'Finch & Co', 'app.contact_email' => 'hello@example.com']));

test('the privacy page says who runs the game and how to reach them', function () {
    $this->get('/privacy')
        ->assertOk()
        ->assertSee('Finch &amp; Co runs Bluffinch.', false)
        ->assertSee('href="mailto:hello@example.com"', false);
});

test('the privacy page promises the deletion the server is set up to do', function () {
    config(['logging.channels.daily.max_files' => 9]);

    $this->get('/privacy')
        ->assertSee('at the latest after '.Report::KEPT_DAYS.' days')
        ->assertSee('They are deleted after 9 days.');
});

test('the terms are linked from the home page and shown in both languages', function (string $locale, string $title) {
    $this->withSession(['locale' => $locale])->get('/')->assertSee(route('terms'));
    $this->withSession(['locale' => $locale])->get('/terms')->assertOk()->assertSee($title);
})->with([
    ['en', 'Terms'],
    ['az', 'Qaydalar'],
]);
