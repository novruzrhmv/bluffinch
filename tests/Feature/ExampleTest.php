<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('screen readers hear the name of the game as the home heading', function () {
    // Browsers keep only the first alt, so an empty one ahead of the name would silence it.
    expect($this->get('/')->getContent())->toMatch('/<h1><img(?:(?! alt=).)* alt="'.preg_quote(config('app.name'), '/').'"/');
});
