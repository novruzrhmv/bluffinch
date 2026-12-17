<?php

test('a first visit follows the browser language', function (string $header, string $expected) {
    $this->get('/', ['Accept-Language' => $header])
        ->assertOk()
        ->assertSee("lang=\"{$expected}\"", false);
})->with([
    'azerbaijani' => ['az-AZ,az;q=0.9,en;q=0.5', 'az'],
    'english' => ['en-GB,en;q=0.9', 'en'],
    'unsupported language falls back to english' => ['fr-FR,fr;q=0.9', 'en'],
]);

test('a chosen language beats the browser language on later visits', function () {
    $this->from('/')->post('/locale', ['locale' => 'az'])->assertRedirect('/');

    $this->get('/', ['Accept-Language' => 'en'])->assertSee('lang="az"', false);
});

test('an unsupported language is rejected and not remembered', function () {
    $this->post('/locale', ['locale' => 'xx'])
        ->assertSessionHasErrors('locale')
        ->assertSessionMissing('locale');
});
