<?php

use Illuminate\Support\Facades\File;

test('every interface text has an azerbaijani translation', function () {
    $translations = File::json(lang_path('az.json'));

    $used = collect(File::allFiles(resource_path('views')))
        ->merge(File::allFiles(app_path()))
        ->flatMap(function ($file) {
            preg_match_all("/(?:__|trans_choice)\('((?:[^'\\\\]|\\\\.)+)'/", $file->getContents(), $matches);

            return $matches[1];
        })
        ->map(fn (string $key) => stripslashes($key))
        ->unique();

    expect($used)->not->toBeEmpty()
        ->and($used->diff(array_keys($translations))->values()->all())->toBe([]);
});

test('the home page is shown in the chosen language', function (string $locale, string $headline) {
    $this->withSession(['locale' => $locale])->get('/')->assertOk()->assertSee($headline);
})->with([
    ['en', 'One strange fact. One truth. A flock of convincing fakes.'],
    ['az', 'Bir qəribə fakt. Bir həqiqət. Bir sürü inandırıcı yalan.'],
]);
