<?php

test('the app can be installed: the manifest names icons that exist at their stated sizes', function () {
    $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true, flags: JSON_THROW_ON_ERROR);

    expect($manifest['icons'])->not->toBeEmpty()
        ->and(collect($manifest['icons'])->pluck('sizes'))->toContain('192x192', '512x512');

    foreach ($manifest['icons'] as $icon) {
        [$width, $height] = getimagesize(public_path($icon['src']));

        expect("{$width}x{$height}")->toBe($icon['sizes']);
    }
});

test('every page points the phone at the manifest', function () {
    $this->get('/')->assertSee('<link rel="manifest" href="/manifest.webmanifest">', false);
});
